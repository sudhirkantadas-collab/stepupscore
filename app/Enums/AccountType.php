<?php

namespace App\Enums;

enum AccountType: string
{
    case TERM_LOAN = 'term_loan';
    case CREDIT_CARD = 'credit_card';
    case CASH_CREDIT = 'cash_credit';
    case GOLD_LOAN = 'gold_loan';
    case GOLD_LOAN_CC = 'gold_loan_cc';

    /**
     * Classify an account based on its type and lender information
     */
    public static function classifyAccount(array $account): self
    {
        $accountType = strtolower($account['account_type'] ?? '');
        $lender = strtolower($account['lender_name'] ?? '');

        // Credit Card Detection
        if (strpos($accountType, 'credit card') !== false ||
            strpos($accountType, 'cc') !== false ||
            strpos($lender, 'credit card') !== false) {
            return self::CREDIT_CARD;
        }

        // Gold Loan Detection
        if (strpos($accountType, 'gold') !== false ||
            strpos($lender, 'gold') !== false ||
            strpos($accountType, 'jewel') !== false) {
            return strpos($accountType, 'cc') !== false ?
                self::GOLD_LOAN_CC : self::GOLD_LOAN;
        }

        // Cash Credit/Overdraft Detection
        if (strpos($accountType, 'cash credit') !== false ||
            strpos($accountType, 'cc limit') !== false ||
            strpos($accountType, 'overdraft') !== false ||
            strpos($accountType, 'od') !== false) {
            return self::CASH_CREDIT;
        }

        // Default to term loan
        return self::TERM_LOAN;
    }

    /**
     * Get accounts that use credit limits (credit cards and cash credit)
     */
    public static function getCreditLimitTypes(): array
    {
        return [self::CREDIT_CARD->value, self::CASH_CREDIT->value];
    }

    /**
     * Get gold loan account types
     */
    public static function getGoldLoanTypes(): array
    {
        return [self::GOLD_LOAN->value, self::GOLD_LOAN_CC->value];
    }

    /**
     * Check if this account type uses credit limits
     */
    public function usesCreditLimit(): bool
    {
        return in_array($this, self::getCreditLimitTypes());
    }

    /**
     * Check if this account type is a gold loan
     */
    public function isGoldLoan(): bool
    {
        return in_array($this, self::getGoldLoanTypes());
    }
}
