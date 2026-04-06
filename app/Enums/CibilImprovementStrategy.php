<?php

namespace App\Enums;

enum CibilImprovementStrategy: string
{
    case NEW_LOAN_REQUIRED = 'new_loan_required';
    case CLOSED_ACCOUNTS = 'closed_accounts_strategy';
    case CREDIT_UTILIZATION = 'credit_utilization_strategy';
    case GOLD_LOAN_RENEWAL = 'gold_loan_renewal_strategy';
    case GUARANTOR_USAGE = 'guarantor_usage_strategy';
    case UNUSED_CREDIT_NORMAL = 'utilize_unused_credit_normal';
    case UNUSED_CREDIT_FASTER = 'utilize_unused_credit_faster';
    case CLOSURE_RISK = 'closure_risk_strategy';
    case NORMAL_METHOD = 'normal_method';
    case FASTER_METHOD = 'faster_method';
    case FASTER_WITH_NEW_LOAN = 'faster_with_new_loan';

    /**
     * Get strategy with reason and details based on metrics
     */
    public static function determineOptimalStrategy(array $metrics, int $currentScore, int $minimumOutstanding = 75000): array
    {
        $totalOutstanding = $metrics['total_outstanding'];
        $overduePercentage = $metrics['overdue_percentage'];
        $hasActiveAccounts = $metrics['has_active_accounts'];
        $unusedCredit = $metrics['unused_credit_limits'];
        $closedAccounts = $metrics['closed_accounts_count'];
        $creditUtilizationOpportunity = $metrics['credit_utilization_opportunity'];
        $goldLoanRenewal = $metrics['gold_loan_renewal_needed'];

        // Critical priority scenarios
        if ($closedAccounts > 0 && $totalOutstanding <= 0) {
            return self::CLOSED_ACCOUNTS->getStrategyDetails('critical');
        }

        if (! $hasActiveAccounts || $totalOutstanding <= 0) {
            return self::NEW_LOAN_REQUIRED->getStrategyDetails('critical', ['minimum_outstanding' => $minimumOutstanding]);
        }

        // High priority scenarios
        if ($goldLoanRenewal) {
            return self::GOLD_LOAN_RENEWAL->getStrategyDetails('medium');
        }

        if ($creditUtilizationOpportunity) {
            return self::CREDIT_UTILIZATION->getStrategyDetails('medium');
        }

        if ($unusedCredit > 50000 && $totalOutstanding < $minimumOutstanding) {
            $strategy = $overduePercentage > 20 ? self::UNUSED_CREDIT_FASTER : self::UNUSED_CREDIT_NORMAL;

            return $strategy->getStrategyDetails('medium', ['unused_credit_amount' => $unusedCredit]);
        }

        if ($totalOutstanding < $minimumOutstanding) {
            return self::NEW_LOAN_REQUIRED->getStrategyDetails('high', [
                'recommended_amount' => $minimumOutstanding - $totalOutstanding,
                'minimum_outstanding' => $minimumOutstanding,
            ]);
        }

        // Overdue-based strategies
        if ($overduePercentage >= 30) {
            return self::FASTER_METHOD->getStrategyDetails('urgent');
        }

        if ($overduePercentage > 0) {
            return self::FASTER_METHOD->getStrategyDetails('high');
        }

        // Default clean account strategy
        return self::NORMAL_METHOD->getStrategyDetails('standard');
    }

    /**
     * Get detailed strategy information
     */
    public function getStrategyDetails(string $priority, array $additionalData = []): array
    {
        $details = [
            'type' => $this->value,
            'priority' => $priority,
        ];

        return match ($this) {
            self::CLOSED_ACCOUNTS => array_merge($details, [
                'reason' => 'Accounts closed (O/S = 0) - NEW LOAN MIN 50000-75000 required, pay 30,30,20,10',
                'score_impact_range' => 'Normal: 651-656, 646-651, 641-646 | Faster: 650-680, 670-690, 690-710',
                'closure_warning' => 'Score may decrease 5-10 points monthly without active accounts',
            ]),

            self::NEW_LOAN_REQUIRED => array_merge($details, [
                'reason' => 'No active accounts - create account ₹' . number_format($additionalData['minimum_outstanding'] ?? 75000, 0) . '+, pay 30,30,20,10',
                'score_impact_range' => '+20-30 points per month',
                'recommended_amount' => $additionalData['recommended_amount'] ?? ($additionalData['minimum_outstanding'] ?? 75000),
            ]),

            self::GOLD_LOAN_RENEWAL => array_merge($details, [
                'reason' => 'Gold loan renewal recommended with family member splitting for better utilization',
                'score_impact_range' => 'Renewal + utilization optimization',
            ]),

            self::CREDIT_UTILIZATION => array_merge($details, [
                'reason' => 'Credit card/Cash credit limit utilization strategy available',
                'approach' => 'Optimize utilization ratios and payment patterns',
            ]),

            self::UNUSED_CREDIT_NORMAL,
            self::UNUSED_CREDIT_FASTER => array_merge($details, [
                'reason' => 'Unused credit limit available: ₹' . number_format($additionalData['unused_credit_amount'] ?? 0, 0),
                'unused_credit_amount' => $additionalData['unused_credit_amount'] ?? 0,
            ]),

            self::CLOSURE_RISK => array_merge($details, [
                'reason' => 'Gold loan closure risk detected - gradual payment strategy needed',
                'risk_details' => $additionalData['risk_details'] ?? [],
            ]),

            self::FASTER_METHOD => array_merge($details, match ($priority) {
                'urgent' => [
                    'reason' => 'OD ≥30% of total O/S - score will increase 20-30 points in 1st month',
                    'score_impact_range' => '+20-30 points (Month 1)',
                ],
                'high' => [
                    'reason' => 'Any partial payment with remaining OD will decrease score 5-10 points',
                    'warning' => 'Must clear OD completely to avoid score decrease',
                ],
                default => [
                    'reason' => 'Aggressive payment strategy for faster results',
                ]
            }),

            self::NORMAL_METHOD => array_merge($details, [
                'reason' => 'OD = 0, payment on time - score increase 0-5 points per month',
                'score_impact_range' => '0-5 points per month',
            ]),

            default => $details,
        };
    }

    /**
     * Check if this strategy requires a new loan
     */
    public function requiresNewLoan(): bool
    {
        return in_array($this, [
            self::NEW_LOAN_REQUIRED,
            self::CLOSED_ACCOUNTS,
            self::FASTER_WITH_NEW_LOAN,
        ]);
    }

    /**
     * Check if this strategy is time-critical
     */
    public function isCritical(): bool
    {
        return in_array($this, [
            self::CLOSED_ACCOUNTS,
            self::NEW_LOAN_REQUIRED,
        ]);
    }

    /**
     * Check if this strategy involves credit utilization
     */
    public function involvesCreditUtilization(): bool
    {
        return in_array($this, [
            self::CREDIT_UTILIZATION,
            self::UNUSED_CREDIT_NORMAL,
            self::UNUSED_CREDIT_FASTER,
        ]);
    }
}
