<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Enum;
use Prism\Bedrock\Bedrock;
use Prism\Bedrock\Enums\BedrockSchema;
use Prism\Prism\Exceptions\PrismException;
use Prism\Prism\Prism;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\EnumSchema;
use Prism\Prism\Schema\NumberSchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;
use Prism\Prism\ValueObjects\Media\Document;

class CibilReportExtractor
{
    private string $model;

    public function __construct()
    {
        $this->model = config('prism.providers.bedrock.model', 'amazon.nova-lite-v1:0');
    }

    public function extractReportData(string $pdfFile): ?array
    {
        try {
            $pdfFilePath = Storage::path($pdfFile);

            // Validate PDF file exists
            if (!file_exists($pdfFilePath)) {
                throw new Exception("PDF file not found: {$pdfFilePath}");
            }

            // Extract basic information first (including accounts count)
            $basicInfo = $this->extractBasicInformation($pdfFilePath);
            if (! $basicInfo) {
                throw new Exception('Failed to extract basic information');
            }

            // dd($basicInfo);

            // Get total accounts count for pagination
            $totalAccounts = $basicInfo['accounts_count'] ?? 0;
            $allAccounts = [];

            if ($totalAccounts <= 0) {
                Log::warning('No accounts found in basic info extraction');
            } elseif ($totalAccounts <= 20) {
                // For smaller account counts, extract all in one go
                $accountsChunk = $this->extractAccountsList($pdfFilePath, 1, $totalAccounts);
                if ($accountsChunk !== null && !empty($accountsChunk)) {
                    $allAccounts = $accountsChunk;
                } else {
                    Log::warning("Failed to extract any accounts despite count of {$totalAccounts}");
                }
            } else {
                // For larger account counts, use pagination
                $accountsPerPage = 15;
                $totalPages = max(1, ceil($totalAccounts / $accountsPerPage));

                for ($page = 1; $page <= $totalPages; $page++) {
                    $accountsChunk = $this->extractAccountsList($pdfFilePath, $page, $accountsPerPage);
                    if ($accountsChunk === null || empty($accountsChunk)) {
                        Log::warning("Failed to extract accounts page {$page}/{$totalPages}");
                        continue;
                    }
                    $allAccounts = array_merge($allAccounts, $accountsChunk);
                }
            }

            // Merge the results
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

    private function extractBasicInformation(string $pdfFilePath): ?array
    {
        try {
            $schema = $this->buildBasicInfoSchema();

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withProviderOptions(['apiSchema' => BedrockSchema::Converse])
                ->withSystemPrompt(view('prompts.cibil-extract-basic-info'))
                ->withSchema($schema)
                ->withPrompt(
                    'Please analyze this attached CIBIL report PDF and extract ONLY the basic information (personal details, report metadata) according to the system instructions. IMPORTANT: Count ALL accounts mentioned anywhere in the report accurately - this count will be used for pagination.',
                    [Document::fromLocalPath(
                        path: $pdfFilePath,
                        title: 'CIBIL Report PDF'
                    )]
                )
                ->asStructured();

            return $response->structured;
        } catch (Exception $e) {
            Log::error('Basic information extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    private function extractAccountsList(string $pdfFilePath, int $page = 1, int $limit = 10): ?array
    {
        try {
            $schema = $this->buildAccountsSchema();

            // Create appropriate prompt based on whether this is paginated or not
            if ($page === 1 && $limit >= 20) {
                // Single extraction for all accounts
                $promptText = "Please analyze the attached CIBIL report PDF and extract ALL account details according to the system instructions. Look for all credit accounts, loans, credit cards, and other financial accounts mentioned in the document. Return all accounts as a JSON array with complete details for each account.";
            } else {
                // Paginated extraction
                $startAccount = ($page - 1) * $limit + 1;
                $endAccount = $page * $limit;
                $promptText = "Please analyze the attached CIBIL report PDF and extract account details according to the system instructions. This is page {$page} of the extraction. Look for accounts numbered approximately {$startAccount} to {$endAccount} in the document order. Extract up to {$limit} accounts from this section of the document.";
            }

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withProviderOptions(['apiSchema' => BedrockSchema::Converse])
                ->withMaxTokens(8000)
                ->withSystemPrompt(view('prompts.cibil-extract-all-accounts'))
                ->withSchema($schema)
                ->withPrompt(
                    $promptText,
                    [Document::fromLocalPath(
                        path: $pdfFilePath,
                        title: 'CIBIL Report PDF'
                    )]
                )
                ->withClientOptions([
                    'timeout' => 90,
                ])
                ->asStructured();

            return $response->structured;
        } catch (Exception $e) {
            Log::error("Accounts list extraction failed for page {$page}", [
                'error' => $e->getMessage(),
                'page' => $page,
                'limit' => $limit,
                'trace' => $e->getTraceAsString(),
            ]);

            return [];
        }
    }

    private function buildBasicInfoSchema(): ObjectSchema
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

                new NumberSchema('accounts_count', 'Count of all accounts'),
            ],
            requiredFields: ['report_date', 'cibil_score', 'name', 'address', 'dob', 'pan', 'gender', 'mobile_phone', 'email', 'accounts_count'],
        );
    }

    private function buildAccountsSchema(): ArraySchema
    {
        $accountSchema = new ObjectSchema(
            name: 'account',
            description: 'CIBIL account with complete information',
            properties: [
                new StringSchema('lender_name', 'Bank/lender name'),
                new StringSchema('account_number', 'Account number'),
                new StringSchema('account_type', 'Account type (Credit Card, Personal Loan, etc.)'),
                new StringSchema('ownership', 'Individual/Joint ownership', nullable: true),
                new StringSchema('date_reported', 'Date reported', nullable: true),
                new StringSchema('open_date', 'Account open date', nullable: true),
                new StringSchema('close_date', 'Account close date if closed', nullable: true),
                new StringSchema('last_pay_date', 'Last payment date', nullable: true),
                new StringSchema('sanction_amount', 'Sanctioned amount'),
                new StringSchema('emi', 'EMI amount', nullable: true),
                new StringSchema('current_balance', 'Current outstanding balance'),
                new StringSchema('overdue_amount', 'Overdue amount if any'),
                new EnumSchema('account_status', 'Account status', ['Active', 'Closed', 'WrittenOff', 'Settled', 'SUBSubstandard', 'Defaulted', 'SuitFiled', 'Forelosed']),
                new StringSchema('payment_history_24_months', 'Payment history for last 24 months', nullable: true),
                new StringSchema('total_dpd', 'Total days past due', nullable: true),
                new StringSchema('term_months', 'Loan term in months', nullable: true),
                new StringSchema('rate_of_interest', 'Interest rate', nullable: true),
            ],
            requiredFields: ['lender_name', 'account_number', 'account_type', 'account_status', 'sanction_amount', 'current_balance', 'overdue_amount']
        );

        return new ArraySchema(
            name: 'accounts_list',
            description: 'List of all accounts found in the CIBIL report',
            items: $accountSchema
        );
    }


}
