<?php

namespace App\Services;

use App\Enums\AccountType;
use Exception;
use Illuminate\Support\Facades\Log;

class CibilReportProcessor
{
    private const MINIMUM_OUTSTANDING_FOR_IMPROVEMENT = 75000;
    private const SCORE_VARIATION_RANGE = 30;
    private const DEFAULT_CIBIL_SCORE = 600;
    private const HIGH_OVERDUE_THRESHOLD = 30; // 30% or more overdue triggers aggressive improvement

    public function process(?array $cibilData): array
    {
        if (! $cibilData) {
            return [];
        }

        try {
            // Categorize accounts first
            $allAccounts = $cibilData['accounts_list'] ?? [];
            $categorizedAccounts = $this->categorizeAccounts($allAccounts);

            // Add categorized accounts back to cibil data for processing
            $cibilDataWithCategories = array_merge($cibilData, $categorizedAccounts);

            $criticalMetrics = $this->calculateCriticalMetrics($cibilDataWithCategories);
            $scoringSummary = $this->calculateScoringSummary($cibilDataWithCategories, $criticalMetrics);
            $actionSteps = $this->calculateActionSteps($cibilDataWithCategories);
            $improvementRecommendations = $this->generateImprovementRecommendations($cibilDataWithCategories, $criticalMetrics);

            // dd($improvementRecommendations);

            // dd(array_merge($categorizedAccounts, [
            //     'report_summary' => $criticalMetrics['report_summary'],
            //     'scoring_summary' => $scoringSummary,
            //     'action_steps' => $actionSteps,
            //     'improvements' => $improvementRecommendations,
            // ]));

            return array_merge($categorizedAccounts, [
                'report_summary' => $criticalMetrics['report_summary'],
                'scoring_summary' => $scoringSummary,
                'action_steps' => $actionSteps,
                'improvements' => $improvementRecommendations,
            ]);
        } catch (Exception $e) {
            Log::error('CIBIL report processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [];
        }
    }

    public function generateImprovementRecommendations(?array $cibilData, array $criticalMetrics = []): array
    {
        if (! $cibilData) {
            return [
                'normal_method' => ['steps' => []],
                'faster_method' => ['steps' => []],
            ];
        }

        try {
            $currentScore = $cibilData['cibil_score'] ?? self::DEFAULT_CIBIL_SCORE;

            $normalMethod = $this->generateNormalBehaviorMethod($cibilData, $criticalMetrics, $currentScore);
            $fasterMethod = $this->generateFasterImprovementMethod($cibilData, $criticalMetrics, $currentScore);

            return [
                'normal_method' => $normalMethod,
                'faster_method' => $fasterMethod,
            ];
        } catch (Exception $e) {
            Log::error('CIBIL improvement calculation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [
                'normal_method' => ['steps' => []],
                'faster_method' => ['steps' => []],
            ];
        }
    }

    private function categorizeAccounts(array $allAccounts): array
    {
        $activeAccounts = [];
        $closedAccounts = [];
        $negativeAccounts = [];

        foreach ($allAccounts as $account) {
            $currentBalance = $this->parseAmountString($account['current_balance'] ?? '0');
            $amountDue = $this->parseAmountString($account['amount_due'] ?? '0');
            $overdueAmount = $this->parseAmountString($account['overdue_amount'] ?? '0');
            $accountStatus = strtoupper($account['account_status'] ?? '');
            $paymentHistory = strtoupper($account['payment_history_24_months'] ?? '');

            // Check for negative accounts first (highest priority)
            if (
                strpos($accountStatus, 'SETTLED') !== false ||
                strpos($accountStatus, 'WRITE OFF') !== false ||
                strpos($accountStatus, 'SUIT FILED') !== false ||
                strpos($paymentHistory, 'SETTLED') !== false ||
                strpos($paymentHistory, 'WRITE OFF') !== false ||
                strpos($paymentHistory, 'SUIT') !== false
            ) {
                $negativeAccounts[] = $account;
            }
            // Check for active accounts
            elseif ($currentBalance > 0 || $amountDue > 0 || $overdueAmount > 0) {
                $activeAccounts[] = $account;
            }
            // All others are closed accounts
            else {
                $closedAccounts[] = $account;
            }
        }

        return [
            'active_accounts_list' => $activeAccounts,
            'closed_accounts_list' => $closedAccounts,
            'negative_accounts_list' => $negativeAccounts,
        ];
    }

    private function calculateCriticalMetrics(array $cibilData): array
    {
        // Get all accounts and categorize them
        $allAccounts = $cibilData['accounts_list'] ?? [];
        $categorizedAccounts = $this->categorizeAccounts($allAccounts);

        $activeAccounts = $categorizedAccounts['active_accounts_list'];
        $closedAccounts = $categorizedAccounts['closed_accounts_list'];
        $negativeAccounts = $categorizedAccounts['negative_accounts_list'];

        $totalOutstanding = 0;
        $totalOverdue = 0;
        $hasActiveAccounts = false;
        $activeAccountsCount = 0;
        $closedAccountsCount = count($closedAccounts);
        $accountsByType = [];
        $unusedCreditLimits = 0;
        $totalCreditLimit = 0;
        $creditUtilizationOpportunity = false;
        $goldLoanRenewalNeeded = false;

        // Report summary calculations
        $securedAmount = 0;
        $unsecuredAmount = 0;
        $housingLapLoan = 0;
        $personalBusinessLoan = 0;
        $creditCard = 0;
        $consumerLoan = 0;
        $woSettSuitCount = 0;
        $woSettSuitAmount = 0;

        foreach ($activeAccounts as $account) {
            $outstandingAmount = $this->parseAmountString($account['current_balance'] ?? '0');
            $overdueAmount = $this->parseAmountString($account['amount_due'] ?? '0');
            $sanctionAmount = $this->parseAmountString($account['sanction_amount'] ?? '0');
            $accountType = AccountType::classifyAccount($account);

            if ($outstandingAmount == 0 && $sanctionAmount > 0) {
                $closedAccountsCount++;
            }

            if ($outstandingAmount > 0 || $sanctionAmount > 0) {
                $hasActiveAccounts = true;
                $activeAccountsCount++;

                if (! isset($accountsByType[$accountType->value])) {
                    $accountsByType[$accountType->value] = [];
                }

                $utilization = $sanctionAmount > 0 ? ($outstandingAmount / $sanctionAmount) * 100 : 0;

                $accountsByType[$accountType->value][] = [
                    'outstanding' => $outstandingAmount,
                    'credit_limit' => $sanctionAmount,
                    'utilization' => $utilization,
                    'account_details' => $account,
                ];

                if (in_array($accountType->value, AccountType::getCreditLimitTypes())) {
                    $totalCreditLimit += $sanctionAmount;
                    if ($sanctionAmount > $outstandingAmount) {
                        $unusedCreditLimits += ($sanctionAmount - $outstandingAmount);
                    }
                    if ($utilization > 30) {
                        $creditUtilizationOpportunity = true;
                    }
                }

                if (in_array($accountType->value, AccountType::getGoldLoanTypes()) && $utilization > 70) {
                    $goldLoanRenewalNeeded = true;
                }

                // Categorize by account type for report summary
                switch ($accountType->value) {
                    case 'housing_loan':
                    case 'loan_against_property':
                        $housingLapLoan += $outstandingAmount;
                        $securedAmount += $outstandingAmount;
                        break;
                    case 'personal_loan':
                    case 'business_loan':
                        $personalBusinessLoan += $outstandingAmount;
                        $unsecuredAmount += $outstandingAmount;
                        break;
                    case 'credit_card':
                        $creditCard += $outstandingAmount;
                        $unsecuredAmount += $outstandingAmount;
                        break;
                    case 'consumer_loan':
                    case 'consumer_goods_finance':
                        $consumerLoan += $outstandingAmount;
                        $unsecuredAmount += $outstandingAmount;
                        break;
                    case 'gold_loan':
                    case 'vehicle_loan':
                        $securedAmount += $outstandingAmount;
                        break;
                    default:
                        $unsecuredAmount += $outstandingAmount;
                        break;
                }

                // Check for write-offs, settlements, or suit filed
                $paymentHistory = strtoupper($account['payment_history_24_months'] ?? '');
                if (
                    strpos($paymentHistory, 'SUIT') !== false ||
                    strpos($paymentHistory, 'SETT') !== false ||
                    strpos($paymentHistory, 'WO') !== false
                ) {
                    $woSettSuitCount++;
                    $woSettSuitAmount += $outstandingAmount;
                }
            }

            if ($outstandingAmount > 0) {
                $totalOutstanding += $outstandingAmount;
            }

            $totalOverdue += $overdueAmount;
        }

        $overduePercentage = $totalOutstanding > 0 ? ($totalOverdue / $totalOutstanding) * 100 : 0;

        return [
            // Core metrics
            'total_outstanding' => $totalOutstanding,
            'total_overdue' => $totalOverdue,
            'overdue_percentage' => round($overduePercentage, 2),
            'has_active_accounts' => $hasActiveAccounts,
            'active_accounts_count' => $activeAccountsCount,
            'closed_accounts_count' => $closedAccountsCount,
            'accounts_by_type' => $accountsByType,
            'unused_credit_limits' => $unusedCreditLimits,
            'total_credit_limit' => $totalCreditLimit,
            'credit_utilization_opportunity' => $creditUtilizationOpportunity,
            'gold_loan_renewal_needed' => $goldLoanRenewalNeeded,
            'needs_new_loan' => $totalOutstanding < self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT || ! $hasActiveAccounts,
            // Report summary data
            'report_summary' => [
                'active_accounts' => $activeAccountsCount,
                'closed_accounts' => count($closedAccounts),
                'total_accounts' => $activeAccountsCount + count($closedAccounts),
                'total_loan_outstanding' => number_format($totalOutstanding, 0),
                'secured_amount' => number_format($securedAmount, 0),
                'unsecured_amount' => number_format($unsecuredAmount, 0),
                'housing_lap_loan' => number_format($housingLapLoan, 0),
                'personal_business_loan' => number_format($personalBusinessLoan, 0),
                'credit_card' => number_format($creditCard, 0),
                'consumer_loan' => number_format($consumerLoan, 0),
                'wo_sett_suit_count' => (string) $woSettSuitCount,
                'wo_sett_suit_amount' => number_format($woSettSuitAmount, 0),
            ],
        ];
    }

    private function calculateScoringSummary(array $cibilData, array $metrics): array
    {
        // Get categorized accounts
        $allAccounts = $cibilData['accounts_list'] ?? [];
        $categorizedAccounts = $this->categorizeAccounts($allAccounts);
        $activeAccounts = $categorizedAccounts['active_accounts_list'];

        $currentScore = $cibilData['cibil_score'] ?? self::DEFAULT_CIBIL_SCORE;

        $totalDpdLast12Months = 0;
        foreach ($activeAccounts as $account) {
            $paymentHistory = $account['payment_history_24_months'] ?? '';
            $dpdMatches = [];
            preg_match_all('/\d+/', $paymentHistory, $dpdMatches);

            $matchedNumbers = $dpdMatches[0] ?? [];
            $dpdValues = array_slice($matchedNumbers, 0, 12);
            foreach ($dpdValues as $dpd) {
                if ((int) $dpd > 0) {
                    $totalDpdLast12Months += (int) $dpd;
                }
            }
        }

        $overduePercentage = $metrics['overdue_percentage'] ?? 0;
        $hasActiveAccounts = $metrics['has_active_accounts'] ?? false;

        $score1Month = $currentScore;
        if ($overduePercentage > 0) {
            $score1Month -= min(15, $overduePercentage * 0.5);
        } elseif ($hasActiveAccounts && $overduePercentage == 0) {
            $score1Month += rand(2, 8);
        }

        $score2Months = $score1Month;
        if ($overduePercentage > 0) {
            $score2Months -= min(10, $overduePercentage * 0.3);
        } elseif ($hasActiveAccounts && $overduePercentage == 0) {
            $score2Months += rand(5, 12);
        }

        return [
            'dpd_recent_12_months' => (string) $totalDpdLast12Months,
            'score_prediction_1_month' => (string) max(300, min(900, (int) $score1Month)),
            'score_prediction_2_months' => (string) max(300, min(900, (int) $score2Months)),
        ];
    }

    private function calculateActionSteps(array $cibilData): array
    {
        // Get categorized accounts
        $allAccounts = $cibilData['accounts_list'] ?? [];
        $categorizedAccounts = $this->categorizeAccounts($allAccounts);
        $activeAccounts = $categorizedAccounts['active_accounts_list'];

        $actionSteps = [];

        foreach ($activeAccounts as $account) {
            $overdueAmount = $this->parseAmountString($account['amount_due'] ?? '0');

            if ($overdueAmount > 1) {
                $actionItems = [];

                if ($overdueAmount > 50000) {
                    $actionItems[] = 'URGENT: Contact bank immediately to avoid legal action';
                    $actionItems[] = 'Negotiate payment plan or settlement';
                    $actionItems[] = 'Consider loan restructuring options';
                } elseif ($overdueAmount > 10000) {
                    $actionItems[] = 'Contact bank within 7 days';
                    $actionItems[] = 'Pay minimum dues to avoid further penalties';
                    $actionItems[] = 'Set up EMI auto-debit to avoid future defaults';
                } else {
                    $actionItems[] = 'Clear overdue amount immediately';
                    $actionItems[] = 'Ensure timely future payments';
                }

                $actionSteps[] = [
                    'lender_name' => $account['lender_name'] ?? '',
                    'account_number' => $account['account_number'] ?? '',
                    'account_type' => $account['account_type'] ?? '',
                    'ownership' => $account['ownership'] ?? '',
                    'date_reported' => $account['date_reported'] ?? '',
                    'loan_acc_open_date' => $account['open_date'] ?? '',
                    'sanction_amount' => $account['sanction_amount'] ?? '',
                    'emi' => $account['emi'] ?? '',
                    'overdue' => number_format($overdueAmount, 0),
                    'action_items' => $actionItems,
                ];
            }
        }

        return $actionSteps;
    }

    private function generateNormalBehaviorMethod(array $cibilData, array $metrics, int $currentScore): array
    {
        $totalOutstanding = $metrics['total_outstanding'];
        $totalOverdue = $metrics['total_overdue'];
        $hasActiveAccounts = $metrics['has_active_accounts'];

        if (! $hasActiveAccounts || $totalOutstanding <= 0) {
            return [
                'steps' => [],
                'method_summary' => [
                    'approach' => 'No active accounts found - extension of existing behavior not applicable',
                    'recommendation' => 'See faster method for active improvement strategy',
                ],
            ];
        }

        $steps = [];

        if ($totalOverdue > 0) {
            $steps[] = [
                'method' => 'Continue existing payment pattern with overdue amount ₹' . number_format($totalOverdue, 0),
                'expected_score' => $currentScore - 5 . ' to ' . ($currentScore - 10),
                'expected_duration' => 'Ongoing',
                'calculation_details' => [
                    'current_overdue' => $totalOverdue,
                    'score_impact' => 'Negative: -5 to -10 points monthly due to continuing overdue',
                    'pattern_note' => 'Extension of existing behavior with overdue amounts',
                ],
            ];
        } else {
            $steps[] = [
                'method' => 'Continue existing payment pattern on ₹' . number_format($totalOutstanding, 0) . ' outstanding',
                'expected_score' => $currentScore . ' to ' . ($currentScore + 5),
                'expected_duration' => 'Ongoing',
                'calculation_details' => [
                    'current_outstanding' => $totalOutstanding,
                    'score_impact' => 'Minimal: 0-5 points improvement with regular payments',
                    'pattern_note' => 'Extension of existing payment behavior pattern',
                ],
            ];
        }

        return [
            'steps' => $steps,
            'method_summary' => [
                'approach' => 'Extension of existing/previous behavior pattern of the borrower',
                'total_outstanding' => $totalOutstanding,
                'total_overdue' => $totalOverdue,
                'expected_outcome' => $totalOverdue > 0 ? 'Score decline due to continued overdue' : 'Minimal score improvement',
            ],
        ];
    }

    private function generateFasterImprovementMethod(array $cibilData, array $metrics, int $currentScore): array
    {
        $totalOutstanding = $metrics['total_outstanding'];
        $totalOverdue = $metrics['total_overdue'];
        $unusedCredit = $metrics['unused_credit_limits'];
        $hasActiveAccounts = $metrics['has_active_accounts'];

        $steps = [];
        $cumulativeScoreMin = $currentScore;
        $cumulativeScoreMax = $currentScore;

        // Step A: Check for overdue accounts
        if ($totalOverdue > 0) {
            $scoreRange = $this->calculateScoreImprovement(($totalOverdue / max($totalOutstanding, 1)) * 100, 100, 1, true, 'faster');
            $cumulativeScoreMin += $scoreRange['min'];
            $cumulativeScoreMax += $scoreRange['max'];

            $steps[] = [
                'method' => 'Step A: Pay TOTAL overdue amount ₹' . number_format($totalOverdue, 0) . ' (MANDATORY FIRST)',
                'expected_score' => $cumulativeScoreMin . '-' . $cumulativeScoreMax,
                'expected_duration' => '1 month',
                'calculation_details' => [
                    'overdue_amount' => $totalOverdue,
                    'score_improvement_range' => $scoreRange['min'] . ' to ' . $scoreRange['max'] . ' points',
                    'strategic_importance' => 'CRITICAL - Must clear all overdue first',
                ],
            ];
        }

        // Calculate remaining balance after overdue payment
        $remainingBalance = $totalOutstanding - $totalOverdue;

        // Check available options for ₹75,000 threshold
        $availableBalance = $remainingBalance;
        $canUseUnusedCredit = $unusedCredit >= self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT;

        if ($canUseUnusedCredit) {
            $availableBalance = max($remainingBalance, $unusedCredit);
        }

        // Decide strategy based on available balance
        if ($availableBalance >= self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT) {
            // Use existing accounts/credit with 30%, 30%, 20%, 10% pattern
            return $this->generateExistingBalanceStrategy($steps, $remainingBalance, $unusedCredit, $cumulativeScoreMin, $cumulativeScoreMax);
        } else {
            // Open new loan accounts
            return $this->generateNewLoanStrategy($steps, $remainingBalance, $cumulativeScoreMin, $cumulativeScoreMax);
        }
    }

    private function generateExistingBalanceStrategy(array $existingSteps, float $remainingBalance, float $unusedCredit, int $scoreMin, int $scoreMax): array
    {
        $steps = $existingSteps;
        $workingBalance = $remainingBalance;

        // If insufficient remaining balance but have unused credit ≥ ₹75,000
        if ($remainingBalance < self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT && $unusedCredit >= self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT) {
            $utilizationAmount = self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT;
            $workingBalance = $utilizationAmount;

            $steps[] = [
                'method' => 'Step B: Utilize unused credit ₹' . number_format($utilizationAmount, 0) . ' (Credit Limit - Current Balance ≥ ₹75,000)',
                'expected_score' => $scoreMin . '-' . $scoreMax,
                'expected_duration' => count($existingSteps) + 1 . ' month',
                'calculation_details' => [
                    'unused_credit_utilized' => $utilizationAmount,
                    'strategy_note' => 'Using existing credit facilities - no new loan required',
                    'account_types' => 'Credit Card, Cash Credit, Overdraft accounts',
                ],
            ];
        }

        // Apply 30%, 30%, 20%, 10% payment pattern
        $paymentPercentages = [30, 30, 20, 10];
        $remaining = $workingBalance;
        $startMonth = count($steps) + 1;

        foreach ($paymentPercentages as $index => $percentage) {
            $month = $startMonth + $index;
            $payment = $remaining * ($percentage / 100);
            $remaining -= $payment;

            $scoreRange = $this->calculateScoreImprovement(0, $percentage, $month - count($existingSteps));
            $scoreMin += $scoreRange['min'];
            $scoreMax += $scoreRange['max'];

            $keepBalance = ($index === count($paymentPercentages) - 1) ? ' - Keep ₹' . number_format($remaining, 0) . ' outstanding' : '';

            $steps[] = [
                'method' => "Month {$month}: Pay ₹" . number_format($payment, 0) . " ({$percentage}% of balance){$keepBalance}",
                'expected_score' => $scoreMin . '-' . $scoreMax,
                'expected_duration' => "{$month} months",
                'calculation_details' => [
                    'payment_amount' => $payment,
                    'payment_percentage' => $percentage,
                    'remaining_balance' => $remaining,
                    'score_improvement_range' => $scoreRange['min'] . ' to ' . $scoreRange['max'] . ' points',
                ],
            ];
        }

        return [
            'steps' => $steps,
            'method_summary' => [
                'approach' => 'Faster method using existing accounts/credit with 30%, 30%, 20%, 10% pattern',
                'total_duration' => count($steps) . ' months',
                'working_balance' => $workingBalance,
                'final_balance' => $remaining,
                'new_loan_required' => 0,
                'uses_unused_credit' => $workingBalance > $remainingBalance,
            ],
        ];
    }

    private function generateNewLoanStrategy(array $existingSteps, float $remainingBalance, int $scoreMin, int $scoreMax): array
    {
        $steps = $existingSteps;
        $requiredLoanAmount = self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT - $remainingBalance;
        $totalWorkingBalance = self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT;

        // Add new loan step
        $loanMonth = count($existingSteps) + 1;
        $steps[] = [
            'method' => "Month {$loanMonth}: Open 1-2 new loan accounts ₹" . number_format($requiredLoanAmount, 0) . ' (to reach minimum ₹75,000 balance)',
            'expected_score' => $scoreMin . '-' . $scoreMax,
            'expected_duration' => $loanMonth . ' month',
            'calculation_details' => [
                'new_loan_amount' => $requiredLoanAmount,
                'existing_balance' => $remainingBalance,
                'total_working_balance' => $totalWorkingBalance,
                'strategy_note' => 'New loan required - insufficient existing balance and unused credit',
            ],
        ];

        // Apply 30%, 30%, 20%, 10% payment pattern on total balance
        $paymentPercentages = [30, 30, 20, 10];
        $remaining = $totalWorkingBalance;
        $startMonth = count($steps) + 1;

        foreach ($paymentPercentages as $index => $percentage) {
            $month = $startMonth + $index;
            $payment = $remaining * ($percentage / 100);
            $remaining -= $payment;

            $scoreRange = $this->calculateScoreImprovement(0, $percentage, $month - count($existingSteps) + 1);
            $scoreMin += $scoreRange['min'];
            $scoreMax += $scoreRange['max'];

            $keepBalance = ($index === count($paymentPercentages) - 1) ? ' - Keep ₹' . number_format($remaining, 0) . ' outstanding' : '';

            $steps[] = [
                'method' => "Month {$month}: Pay ₹" . number_format($payment, 0) . " ({$percentage}% of total balance){$keepBalance}",
                'expected_score' => $scoreMin . '-' . $scoreMax,
                'expected_duration' => "{$month} months",
                'calculation_details' => [
                    'payment_amount' => $payment,
                    'payment_percentage' => $percentage,
                    'remaining_balance' => $remaining,
                    'score_improvement_range' => $scoreRange['min'] . ' to ' . $scoreRange['max'] . ' points',
                ],
            ];
        }

        return [
            'steps' => $steps,
            'method_summary' => [
                'approach' => 'Faster method with new loan + 30%, 30%, 20%, 10% payment pattern',
                'total_duration' => count($steps) . ' months',
                'new_loan_required' => $requiredLoanAmount,
                'total_working_balance' => $totalWorkingBalance,
                'final_balance' => $remaining,
                'loan_types_suggested' => 'Personal loan, Gold loan, or Business loan',
            ],
        ];
    }

    private function calculateScoreImprovement(float $odPercentage, float $paymentPercentage, int $month, bool $overdueCleared = false, string $scenario = 'normal'): array
    {
        // Case Study Rule 1: OD = 0 and payment on time = 0-5 points (Normal Method)
        if ($odPercentage == 0 && ! $overdueCleared && $scenario === 'normal') {
            return ['min' => 0, 'max' => 5];
        }

        // Case Study Rule 2: Non-payment of OD = decrease 5-10 points per month (Normal Method)
        if ($odPercentage > 0 && ! $overdueCleared && $scenario === 'normal') {
            return ['min' => -10, 'max' => -5];
        }

        // Case Study Rule 3: OD >= 30% cleared = 20-30 points in 1st month (Faster Method)
        if ($odPercentage >= self::HIGH_OVERDUE_THRESHOLD && $month == 1 && $overdueCleared && $scenario === 'faster') {
            return ['min' => 20, 'max' => 30];
        }

        // Case Study Rule 4: Faster method score ranges based on payment percentages
        if ($scenario === 'faster' && $overdueCleared) {
            $scoreRanges = [
                1 => ['min' => 15, 'max' => 25], // Month 1: substantial improvement
                2 => ['min' => 12, 'max' => 20], // Month 2: continued improvement
                3 => ['min' => 8, 'max' => 15],  // Month 3: sustained improvement
            ];

            if (isset($scoreRanges[$month])) {
                return $scoreRanges[$month];
            }
        }

        // Case Study Rule 5: Closed account penalty (Outstanding = 0)
        if ($scenario === 'closed_account') {
            return ['min' => -15, 'max' => -5]; // Consistent with case study showing decline pattern
        }

        // Case Study Rule 6: Partial payment with remaining OD = decrease 5-10 points
        if ($odPercentage > 0 && ! $overdueCleared) {
            return ['min' => -10, 'max' => -5];
        }

        // Apply diminishing returns for subsequent months
        $diminishingFactors = [1 => 1.0, 2 => 0.8, 3 => 0.6, 4 => 0.4];
        $factor = $diminishingFactors[$month] ?? 0.4;

        // Base calculation for other scenarios
        $baseChange = 5 + ($odPercentage * 0.4) + ($paymentPercentage * 0.3);

        // Bonus for clearing overdue completely
        if ($overdueCleared && $odPercentage >= 20) {
            $baseChange += 15; // Significant bonus for OD clearance
        }

        $actualChange = $baseChange * $factor;

        // Case Study Requirement: Score variation range should be 30 points
        $minChange = (int) max(-15, min(self::SCORE_VARIATION_RANGE, round($actualChange * 0.7)));
        $maxChange = (int) max(-15, min(self::SCORE_VARIATION_RANGE, round($actualChange * 1.3)));

        return ['min' => min($minChange, $maxChange), 'max' => max($minChange, $maxChange)];
    }

    private function parseAmountString(string $amountStr): float
    {
        $cleanAmount = preg_replace('/[^\d.-]/', '', $amountStr);

        return (float) $cleanAmount;
    }
}
