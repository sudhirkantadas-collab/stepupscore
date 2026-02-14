<?php

namespace App\Services\Extractors;

use App\Contracts\CibilReportExtractor;
use App\Models\Consumer;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Prism\Prism\Exceptions\PrismException;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\EnumSchema;
use Prism\Prism\Schema\NumberSchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;

abstract class BaseCibilReportExtractor
{
    protected const TIMEOUT_SECONDS = 240;

    protected const MAX_TOKENS_ACCOUNTS = 10000;

    protected string $model = '';

    public function __construct()
    {
        $this->model = $this->getDefaultModel();
        Log::info('Initialized ' . static::class . ' with model: ' . $this->model);
    }

    public function extract(Consumer $consumer): ?array
    {
        try {
            $pdfFilePath = Storage::path($consumer->cibil_document);

            if (! file_exists($pdfFilePath)) {
                throw new Exception("PDF file not found: {$pdfFilePath}");
            }

            $basicInfo = $this->extractBasicInformation($pdfFilePath);
            if (! $basicInfo) {
                throw new Exception('Failed to extract basic information in fallback');
            }

            $accountsResult = $this->extractAccountsList($pdfFilePath);

            $allAccounts = $this->normalizeAccountsList($accountsResult);

            return array_merge($basicInfo, ['accounts_list' => $allAccounts]);
        } catch (PrismException $e) {
            Log::error('CIBIL extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Unexpected error during CIBIL extraction', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    abstract protected function getDefaultModel(): string;

    abstract protected function extractBasicInformation(string $pdfFilePath): ?array;

    abstract protected function extractAccountsList(string $pdfFilePath): ?array;

    protected function normalizeAccountsList(mixed $response): array
    {
        if ($response === null) {
            return [];
        }

        // If response is already an indexed array of accounts
        if (is_array($response) && isset($response[0]) && is_array($response[0])) {
            return $response;
        }

        if (is_array($response)) {
            $accounts = data_get($response, 'accounts_list');
            if (is_array($accounts) && ! empty($accounts)) {
                if (isset($accounts['items']) && is_array($accounts['items'])) {
                    return $accounts['items'];
                }

                if (isset($accounts[0])) {
                    return $accounts;
                }
            }

            $items = data_get($response, 'items');
            if (is_array($items) && ! empty($items)) {
                return $items;
            }

            if (isset($response['lender_name']) || isset($response['account_number'])) {
                return [$response];
            }
        }

        Log::warning('Could not normalize accounts list', [
            'response_type' => gettype($response),
            'response_keys' => is_array($response) ? array_keys($response) : null,
        ]);

        return [];
    }

    protected function buildBasicInfoSchema(): ObjectSchema
    {
        return new ObjectSchema(
            name: 'basic_cibil_info',
            description: 'Basic CIBIL report information - personal details and report metadata only',
            properties: [
                // ===== REPORT HEADER =====
                new StringSchema('report_date', 'Report date in DD/MM/YYYY format'),
                new NumberSchema('cibil_score', 'CIBIL credit score (300-900)'),

                // ===== PERSONAL DETAILS SECTION =====
                new StringSchema('name', 'Full name'),
                new StringSchema('address', 'Complete address with city, state, pincode'),
                new StringSchema('dob', 'Date of birth in DD/MM/YYYY'),
                new StringSchema('pan', 'PAN number'),
                new StringSchema('gender', 'Gender - MALE/FEMALE'),
                new StringSchema('mobile_phone', 'Mobile phone number'),
                new StringSchema('email', 'Email address'),
            ],
            requiredFields: ['report_date', 'cibil_score', 'name', 'address', 'dob', 'pan', 'gender', 'mobile_phone', 'email'],
        );
    }

    protected function buildAccountsSchema(): ArraySchema
    {
        return new ArraySchema(
            name: 'accounts_list',
            description: 'List of all accounts found in the CIBIL report',
            items: new ObjectSchema(
                name: 'account',
                description: 'CIBIL account with complete information',
                properties: [
                    new StringSchema('lender_name', 'Bank/lender name'),
                    new StringSchema('account_number', 'Account number'),
                    new StringSchema('account_type', 'Account type (Credit Card, Personal Loan, Home Loan, Vehicle Loan, Gold Loan, Business Loan, etc.)'),
                    new StringSchema('ownership', 'Individual/Joint ownership', nullable: true),
                    new StringSchema('date_reported', 'Date reported', nullable: true),
                    new StringSchema('open_date', 'Account open date', nullable: true),
                    new StringSchema('close_date', 'Account close date if closed', nullable: true),
                    new StringSchema('last_pay_date', 'Last payment date', nullable: true),
                    new StringSchema('sanction_amount', 'Sanctioned amount'),
                    new StringSchema('emi', 'EMI amount', nullable: true),
                    new StringSchema('current_balance', 'Current outstanding balance'),
                    new StringSchema('overdue_amount', 'Overdue amount if any'),
                    new EnumSchema('account_status', 'Account status', ['Active', 'Closed', 'WrittenOff', 'Settled', 'SUBSubstandard', 'Defaulted', 'SuitFiled', 'Foreclosed']),
                    new StringSchema('payment_history_24_months', 'Payment history for last 24 months', nullable: true),
                    new StringSchema('total_dpd', 'Total days past due', nullable: true),
                    new StringSchema('term_months', 'Loan term in months', nullable: true),
                    new StringSchema('rate_of_interest', 'Interest rate', nullable: true),
                ],
                requiredFields: ['lender_name', 'account_number', 'account_type', 'account_status', 'sanction_amount', 'current_balance', 'overdue_amount']
            )
        );
    }
}
