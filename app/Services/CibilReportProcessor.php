<?php

namespace App\Services;

use App\Enums\AccountStatus;
use App\Enums\AccountType;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use ValueError;

class CibilReportProcessor
{
    private const MINIMUM_OUTSTANDING_FOR_IMPROVEMENT = 75000;
    private const DEFAULT_CIBIL_SCORE = 600;

    public function process(?array $cibilData): array
    {
        if (! $cibilData) {
            return [];
        }

        try {
            $accounts = $this->categorizeAccounts($cibilData['accounts_list']['items'] ?? $cibilData['accounts_list'] ?? []);
            $reportSummary = $this->generateReportSummary($accounts);
            $scoringSummary = $this->generateScoringSummary($cibilData, $accounts);
            $actionSteps = $this->generateActionSteps($accounts['active_accounts_list']);
            $improvements = $this->generateImprovements($cibilData, $accounts, $reportSummary);

            return array_merge($accounts, [
                'report_summary' => $reportSummary,
                'scoring_summary' => $scoringSummary,
                'action_steps' => $actionSteps,
                'improvements' => $improvements,
            ]);
        } catch (Exception $e) {
            Log::error('CIBIL report processing failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return [];
        }
    }

    private function categorizeAccounts(array $allAccounts): array
    {
        $activeAccounts = [];
        $closedAccounts = [];
        $negativeAccounts = [];

        // Enhanced deduplication logic to handle OCR errors and similar accounts
        // $uniqueAccounts = $this->deduplicateAccounts($allAccounts);

        foreach ($allAccounts as $account) {
            $currentBalance = $this->parseAmount($account['current_balance'] ?? '0');
            $accountStatusStr = $account['account_status'] ?? 'Active';

            // Process payment history for this account
            $account = $this->processPaymentHistory($account);

            // Normalize account status using enum
            try {
                $accountStatus = AccountStatus::fromCibilString($accountStatusStr);

                if ($accountStatus->isNegative()) {
                    $negativeAccounts[] = $account;
                } elseif ($currentBalance > 0) {
                    $activeAccounts[] = $account;
                } else {
                    $closedAccounts[] = $account;
                }
            } catch (ValueError $e) {
                // If status parsing fails, categorize by balance
                if ($currentBalance > 0) {
                    $activeAccounts[] = $account;
                } else {
                    $closedAccounts[] = $account;
                }
            }
        }

        return [
            'active_accounts_list' => $activeAccounts,
            'closed_accounts_list' => $closedAccounts,
            'negative_accounts_list' => $negativeAccounts,
        ];
    }

    // private function deduplicateAccounts(array $allAccounts): array
    // {
    //     $uniqueAccounts = [];
    //     $duplicatesFound = 0;

    //     foreach ($allAccounts as $account) {
    //         $isDuplicate = false;
    //         $accountKey = null;

    //         // Check against existing accounts for duplicates
    //         foreach ($uniqueAccounts as $key => $existingAccount) {
    //             if ($this->areAccountsDuplicate($account, $existingAccount)) {
    //                 $isDuplicate = true;
    //                 $accountKey = $key;
    //                 break;
    //             }
    //         }

    //         if ($isDuplicate) {
    //             $duplicatesFound++;
    //             // Keep the account with more complete information
    //             if ($this->isMoreCompleteAccount($account, $uniqueAccounts[$accountKey])) {
    //                 Log::debug('Replacing duplicate account with more complete version', [
    //                     'account_number' => $account['account_number'] ?? 'N/A',
    //                     'lender' => $account['lender_name'] ?? 'N/A',
    //                 ]);
    //                 $uniqueAccounts[$accountKey] = $account;
    //             }
    //         } else {
    //             // Add new unique account
    //             $uniqueAccounts[] = $account;
    //         }
    //     }

    //     if ($duplicatesFound > 0) {
    //         Log::info('Deduplication completed', [
    //             'total_accounts' => count($allAccounts),
    //             'duplicates_found' => $duplicatesFound,
    //             'unique_accounts' => count($uniqueAccounts),
    //         ]);
    //     }

    //     return array_values($uniqueAccounts);
    // }

    // private function areAccountsDuplicate(array $account1, array $account2): bool
    // {
    //     // Normalize and compare account numbers first (most reliable identifier)
    //     $accountNum1 = $this->normalizeAccountNumber($account1['account_number'] ?? '');
    //     $accountNum2 = $this->normalizeAccountNumber($account2['account_number'] ?? '');

    //     // Exact account number match is always a duplicate
    //     if (! empty($accountNum1) && $accountNum1 === $accountNum2) {
    //         return true;
    //     }

    //     // Check if accounts are duplicates based on multiple criteria
    //     $lenderMatch = $this->areLenderNamesSimilar(
    //         $account1['lender_name'] ?? '',
    //         $account2['lender_name'] ?? ''
    //     );
    //     $typeMatch = $this->normalizeAccountType($account1['account_type'] ?? '') ===
    //                  $this->normalizeAccountType($account2['account_type'] ?? '');
    //     $sanctionMatch = $this->parseAmount($account1['sanction_amount'] ?? '0') ===
    //                     $this->parseAmount($account2['sanction_amount'] ?? '0');
    //     $dateMatch = $this->areDatesClose($account1['open_date'] ?? '', $account2['open_date'] ?? '');

    //     // If core details match, check if account numbers are similar (OCR errors)
    //     if ($lenderMatch && $typeMatch && $sanctionMatch && $dateMatch) {
    //         // Similar account numbers (allowing for OCR errors)
    //         if ($this->areAccountNumbersSimilar($accountNum1, $accountNum2)) {
    //             return true;
    //         }
    //     }

    //     return false;
    // }

    // private function normalizeAccountNumber(string $accountNumber): string
    // {
    //     return preg_replace('/[^a-zA-Z0-9]/', '', strtoupper($accountNumber));
    // }

    // private function areLenderNamesSimilar(string $lender1, string $lender2): bool
    // {
    //     // Normalize: uppercase, remove common suffixes, trim
    //     $normalize = function (string $name): string {
    //         $name = Str::upper(trim($name));
    //         // Remove common suffixes
    //         $suffixes = ['LTD', 'LIMITED', 'PVT', 'PRIVATE', 'BANK', 'FINANCE', 'FINANCIAL', 'SERVICES', 'CO', 'COMPANY'];
    //         foreach ($suffixes as $suffix) {
    //             $name = preg_replace('/\b' . $suffix . '\b\.?/', '', $name);
    //         }
    //         // Remove extra spaces and punctuation
    //         $name = preg_replace('/[^A-Z0-9]/', '', $name);

    //         return $name;
    //     };

    //     $normalized1 = $normalize($lender1);
    //     $normalized2 = $normalize($lender2);

    //     // Exact match after normalization
    //     if ($normalized1 === $normalized2) {
    //         return true;
    //     }

    //     // One contains the other (e.g., "HDFC" matches "HDFCBANK")
    //     if (! empty($normalized1) && ! empty($normalized2)) {
    //         if (str_contains($normalized1, $normalized2) || str_contains($normalized2, $normalized1)) {
    //             return true;
    //         }
    //     }

    //     return false;
    // }

    // private function normalizeAccountType(string $type): string
    // {
    //     return Str::upper(preg_replace('/[^a-zA-Z]/', '', $type));
    // }

    // private function areDatesClose(string $date1, string $date2): bool
    // {
    //     if (empty($date1) && empty($date2)) {
    //         return true;
    //     }
    //     if (empty($date1) || empty($date2)) {
    //         return false;
    //     }

    //     $timestamp1 = strtotime($date1);
    //     $timestamp2 = strtotime($date2);

    //     if ($timestamp1 === false || $timestamp2 === false) {
    //         return $date1 === $date2;
    //     }

    //     return abs($timestamp1 - $timestamp2) < 86400; // Within 1 day
    // }

    // private function areAccountNumbersSimilar(string $num1, string $num2): bool
    // {
    //     // If lengths are very different, not similar
    //     if (abs(strlen($num1) - strlen($num2)) > 2) {
    //         return false;
    //     }

    //     // Calculate similarity - allow for 1-2 character differences
    //     $distance = levenshtein($num1, $num2);
    //     $maxLength = max(strlen($num1), strlen($num2));

    //     // Allow up to 20% difference or max 3 characters for OCR errors
    //     $allowedDistance = min(3, ceil($maxLength * 0.2));

    //     return $distance <= $allowedDistance;
    // }

    // private function isMoreCompleteAccount(array $newAccount, array $existingAccount): bool
    // {
    //     // Count non-empty fields to determine which account has more complete information
    //     $newAccountFields = 0;
    //     $existingAccountFields = 0;

    //     $fieldsToCheck = [
    //         'open_date', 'close_date', 'last_pay_date', 'sanction_amount', 'emi', 'current_balance', 'overdue_amount', 'account_status', 'term_months', 'rate_of_interest',
    //     ];

    //     foreach ($fieldsToCheck as $field) {
    //         if (! empty($newAccount[$field] ?? null) && $newAccount[$field] !== '0' && $newAccount[$field] !== 'null') {
    //             $newAccountFields++;
    //         }
    //         if (! empty($existingAccount[$field] ?? null) && $existingAccount[$field] !== '0' && $existingAccount[$field] !== 'null') {
    //             $existingAccountFields++;
    //         }
    //     }

    //     return $newAccountFields > $existingAccountFields;
    // }

    private function generateReportSummary(array $accounts): array
    {
        $activeAccounts = $accounts['active_accounts_list'];
        $closedAccounts = $accounts['closed_accounts_list'];

        $totals = [
            'secured_amount' => 0,
            'unsecured_amount' => 0,
            'housing_lap_loan' => 0,
            'personal_business_loan' => 0,
            'credit_card' => 0,
            'consumer_loan' => 0,
            'wo_sett_suit_count' => 0,
            'wo_sett_suit_amount' => 0,
        ];

        foreach ($activeAccounts as $account) {
            $outstanding = $this->parseAmount($account['current_balance'] ?? '0');
            $accountType = AccountType::classifyAccount($account);

            // Categorize by loan type using actual AccountType enum values
            switch ($accountType) {
                case AccountType::CREDIT_CARD:
                    $totals['credit_card'] += $outstanding;
                    $totals['unsecured_amount'] += $outstanding;
                    break;
                case AccountType::GOLD_LOAN:
                case AccountType::GOLD_LOAN_CC:
                    $totals['secured_amount'] += $outstanding;
                    break;
                case AccountType::CASH_CREDIT:
                    // Cash credit is typically secured
                    $totals['secured_amount'] += $outstanding;
                    break;
                case AccountType::TERM_LOAN:
                default:
                    // Classify term loans based on account_type string for more granularity
                    $accountTypeStr = strtolower($account['account_type'] ?? '');
                    if (str_contains($accountTypeStr, 'home') || str_contains($accountTypeStr, 'housing') || str_contains($accountTypeStr, 'property') || str_contains($accountTypeStr, 'lap')) {
                        $totals['housing_lap_loan'] += $outstanding;
                        $totals['secured_amount'] += $outstanding;
                    } elseif (str_contains($accountTypeStr, 'vehicle') || str_contains($accountTypeStr, 'auto') || str_contains($accountTypeStr, 'car') || str_contains($accountTypeStr, 'two wheeler')) {
                        $totals['secured_amount'] += $outstanding;
                    } elseif (str_contains($accountTypeStr, 'personal')) {
                        $totals['personal_business_loan'] += $outstanding;
                        $totals['unsecured_amount'] += $outstanding;
                    } elseif (str_contains($accountTypeStr, 'business')) {
                        $totals['personal_business_loan'] += $outstanding;
                        $totals['unsecured_amount'] += $outstanding;
                    } elseif (str_contains($accountTypeStr, 'consumer') || str_contains($accountTypeStr, 'durables')) {
                        $totals['consumer_loan'] += $outstanding;
                        $totals['unsecured_amount'] += $outstanding;
                    } else {
                        // Default unknown term loans to unsecured
                        $totals['unsecured_amount'] += $outstanding;
                    }
                    break;
            }

            // Check for negative status in payment history
            $hasNegativeStatus = false;
            if (isset($account['payment_history']) && is_array($account['payment_history'])) {
                foreach ($account['payment_history'] as $payment) {
                    $dpd = strtoupper($payment['dpd'] ?? '');
                    if (str_contains($dpd, 'SUIT') || str_contains($dpd, 'SETT') || str_contains($dpd, 'WO')) {
                        $hasNegativeStatus = true;
                        break;
                    }
                }
            }

            if ($hasNegativeStatus) {
                $totals['wo_sett_suit_count']++;
                $totals['wo_sett_suit_amount'] += $outstanding;
            }
        }

        $totalOutstanding = $totals['secured_amount'] + $totals['unsecured_amount'];

        return [
            'active_accounts' => count($activeAccounts),
            'closed_accounts' => count($closedAccounts),
            'total_accounts' => count($activeAccounts) + count($closedAccounts),
            'total_loan_outstanding' => number_format($totalOutstanding, 0),
            'secured_amount' => number_format($totals['secured_amount'], 0),
            'unsecured_amount' => number_format($totals['unsecured_amount'], 0),
            'housing_lap_loan' => number_format($totals['housing_lap_loan'], 0),
            'personal_business_loan' => number_format($totals['personal_business_loan'], 0),
            'credit_card' => number_format($totals['credit_card'], 0),
            'consumer_loan' => number_format($totals['consumer_loan'], 0),
            'wo_sett_suit_count' => (string) $totals['wo_sett_suit_count'],
            'wo_sett_suit_amount' => number_format($totals['wo_sett_suit_amount'], 0),
        ];
    }

    private function generateScoringSummary(array $cibilData, array $accounts): array
    {
        $activeAccounts = $accounts['active_accounts_list'];
        $currentScore = $cibilData['cibil_score'] ?? self::DEFAULT_CIBIL_SCORE;

        // Calculate DPD from payment history
        $totalDpd = 0;
        foreach ($activeAccounts as $account) {
            // Handle new array format: payment_history: [{month, dpd}]
            if (isset($account['payment_history']) && is_array($account['payment_history'])) {
                // Get last 12 months (most recent)
                $recentPayments = array_slice($account['payment_history'], -12);
                foreach ($recentPayments as $payment) {
                    $dpd = $payment['dpd'] ?? '0';
                    $totalDpd += $this->parseDpdValue($dpd);
                }
            }
        }

        // Simple score prediction logic
        $score1Month = $currentScore + rand(2, 8);
        $score2Months = $score1Month + rand(5, 12);

        return [
            'dpd_recent_12_months' => (string) $totalDpd,
            'score_prediction_1_month' => (string) max(300, min(900, $score1Month)),
            'score_prediction_2_months' => (string) max(300, min(900, $score2Months)),
        ];
    }

    private function generateActionSteps(array $activeAccounts): array
    {
        $actionSteps = [];

        foreach ($activeAccounts as $account) {
            $overdueAmount = $this->parseAmount($account['overdue_amount'] ?? '0');

            if ($overdueAmount > 1) {
                $actionSteps[] = [
                    'lender_name' => $account['lender_name'] ?? 'N/A',
                    'account_number' => $account['account_number'] ?? 'N/A',
                    'account_type' => $account['account_type'] ?? 'N/A',
                    'overdue_amount' => number_format($overdueAmount, 0),
                    'total_outstanding' => $account['current_balance'] ?? '0',
                    'days_past_due' => $account['days_past_due'] ?? 'N/A',
                    'action_required' => 'Pay overdue amount immediately',
                ];
            }
        }

        return $actionSteps;
    }

    private function generateImprovements(array $cibilData, array $accounts, array $reportSummary): array
    {
        $activeAccounts = $accounts['active_accounts_list'];
        $currentScore = $cibilData['cibil_score'] ?? self::DEFAULT_CIBIL_SCORE;
        $totalOutstanding = $this->parseAmount($reportSummary['total_loan_outstanding']);
        $totalOverdue = $this->calculateTotalOverdue($activeAccounts);

        $fasterMethod = $this->generateMethod($totalOutstanding, $totalOverdue, $currentScore);
        $normalMethod = [];
        $scoreMin = max(300, $currentScore - 5);
        $scoreMax = min(900, $currentScore + 5);
        foreach ($fasterMethod as $step) {
            $normalMethod[] = [
                'action' => 'Continue Regular Payments',
                'score' => $scoreMin . '-' . $scoreMax,
                'months' => $step['months'],
            ];
        }

        return [
            'faster_method' => $fasterMethod,
            'normal_method' => $normalMethod,
        ];
    }

    private function generateMethod(float $totalOutstanding, float $totalOverdue, int $currentScore): array
    {
        // Faster method logic
        $steps = [];
        $scoreMin = $currentScore;
        $scoreMax = $currentScore;
        $month = 1;

        // Clear overdue if any
        if ($totalOverdue > 0) {
            $scoreMin += 20;
            $scoreMax += 30;
            $steps[] = [
                'action' => 'Pay total overdue ₹' . number_format($totalOverdue, 0),
                'score' => $scoreMin . '-' . $scoreMax,
                'months' => $month,
            ];
            $month++;
        }

        // Determine strategy based on outstanding amount
        if ($totalOutstanding >= self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT) {
            // Use existing balance strategy
            $this->addPaymentSteps($steps, $totalOutstanding, $scoreMin, $scoreMax, $month);
        } else {
            // New loan strategy - insufficient outstanding amount
            $newLoanAmount = self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT - $totalOutstanding;
            $steps[] = [
                'action' => 'Take new gold/vehicle loan ₹' . number_format($newLoanAmount, 0) . ' (secured)',
                'score' => $scoreMin . '-' . $scoreMax,
                'months' => $month,
            ];
            $month++;

            // Use the improved total outstanding for payment strategy
            $this->addPaymentSteps($steps, self::MINIMUM_OUTSTANDING_FOR_IMPROVEMENT, $scoreMin, $scoreMax, $month);
        }

        return $steps;
    }

    private function addPaymentSteps(array &$steps, float $totalAmount, int &$scoreMin, int &$scoreMax, int $startMonth): void
    {
        // Only for faster method now
        $paymentCount = 4;
        $percentages = [30, 30, 20, 10];
        $scoreBoosts = [15, 12, 10, 8];

        for ($i = 0; $i < $paymentCount; $i++) {
            $month = $startMonth + $i;
            $scoreMin += $scoreBoosts[$i];
            $scoreMax += $scoreBoosts[$i] + 10;
            $payment = ($totalAmount * $percentages[$i]) / 100;

            $steps[] = [
                'action' => "Pay {$percentages[$i]}% (₹" . number_format($payment, 0) . ') of outstanding',
                'score' => min(900, $scoreMin) . '-' . min(900, $scoreMax),
                'months' => $month,
            ];
        }
    }

    private function calculateTotalOverdue(array $activeAccounts): float
    {
        $total = 0;
        foreach ($activeAccounts as $account) {
            $total += $this->parseAmount($account['overdue_amount'] ?? '0');
        }

        return $total;
    }

    private function parseAmount(string $amountStr): float
    {
        $cleanAmount = preg_replace('/[^\d.-]/', '', $amountStr);

        return (float) $cleanAmount;
    }

    private function parseDpdValue(string $dpd): int
    {
        $normalized = strtoupper(trim($dpd));

        // Handle standard codes
        return match ($normalized) {
            'STD', '000', 'XXX' => 0,
            'DBT', 'SMA', 'LSS', 'SUB' => 0, // Special codes treated as 0 for calculation
            default => (int) preg_replace('/[^\d]/', '', $dpd), // Extract numeric value
        };
    }

    /**
     * Process payment history for an account
     * Adds badge colors, counts, and time-based DPD analysis
     */
    private function processPaymentHistory(array $account): array
    {
        if (empty($account['payment_history']) || ! is_array($account['payment_history'])) {
            // Add default empty stats
            $account['payment_stats'] = [
                'std_count' => 0,
                'dpd_count' => 0,
                'total_payments' => 0,
                'dpd_last_6_months' => 0,
                'dpd_last_12_months' => 0,
                'dpd_last_24_months' => 0,
                'has_recent_dpd' => false,
            ];

            return $account;
        }

        $paymentHistory = $account['payment_history'];
        $totalPayments = count($paymentHistory);
        $stdCount = 0;
        $dpdCount = 0;
        $dpd6Months = 0;
        $dpd12Months = 0;
        $dpd24Months = 0;

        // Process each payment and add badge color
        foreach ($paymentHistory as $index => &$payment) {
            $dpdValue = strtoupper(trim($payment['dpd'] ?? 'STD'));

            // Assign badge color based on DPD status
            $payment['badge_color'] = $this->getDpdBadgeColor($dpdValue);
            $payment['is_standard'] = $this->isStandardPayment($dpdValue);

            // Count standard vs non-standard
            if ($payment['is_standard']) {
                $stdCount++;
            } else {
                $dpdCount++;

                // Count DPD by time period (assuming most recent payments are first)
                if ($index < 6) {
                    $dpd6Months++;
                }
                if ($index < 12) {
                    $dpd12Months++;
                }
                if ($index < 24) {
                    $dpd24Months++;
                }
            }
        }
        unset($payment); // Break reference

        // Update the account with processed payment history
        $account['payment_history'] = $paymentHistory;

        // Add payment statistics
        $account['payment_stats'] = [
            'std_count' => $stdCount,
            'dpd_count' => $dpdCount,
            'total_payments' => $totalPayments,
            'dpd_last_6_months' => $dpd6Months,
            'dpd_last_12_months' => $dpd12Months,
            'dpd_last_24_months' => $dpd24Months,
            'has_recent_dpd' => $dpd6Months > 0,
        ];

        return $account;
    }

    /**
     * Get badge color for DPD status
     */
    private function getDpdBadgeColor(string $dpdValue): string
    {
        $normalized = strtoupper(trim($dpdValue));

        return match (true) {
            $this->isStandardPayment($dpdValue) => 'success',
            in_array($normalized, ['DBT', 'SMA', 'LSS', 'SUB']) => 'warning',
            in_array($normalized, ['LOSS', 'NPA', 'WO', 'SETT', 'SUIT']) => 'danger',
            str_starts_with($normalized, '0') && $this->parseDpdValue($dpdValue) > 0 => 'warning',
            $this->parseDpdValue($dpdValue) >= 90 => 'danger',
            $this->parseDpdValue($dpdValue) > 0 => 'warning',
            default => 'gray',
        };
    }

    /**
     * Check if a payment is considered standard (no DPD)
     */
    private function isStandardPayment(string $dpdValue): bool
    {
        $normalized = strtoupper(trim($dpdValue));

        return in_array($normalized, ['STD', '000', 'XXX', 0, '0']);
    }
}
