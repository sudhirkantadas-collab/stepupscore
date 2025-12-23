<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;
use Prism\Bedrock\Bedrock;
use Prism\Prism\Exceptions\PrismException;
use Prism\Prism\Prism;
use Prism\Prism\Schema\ArraySchema;
use Prism\Prism\Schema\NumberSchema;
use Prism\Prism\Schema\ObjectSchema;
use Prism\Prism\Schema\StringSchema;

class CibilReportExtractorService
{
    private const ACCOUNTS_PER_BATCH = 10;

    private string $model;

    public function __construct() {
        $this->model = config('prism.providers.bedrock.model', 'eu.amazon.nova-micro-v1:0');
    }

    public function extractReportData(string $pdfText): ?array
    {
        try {
            // Pre-process the text to improve extraction accuracy
            $cleanedText = $this->preprocessText($pdfText);

            // Stage 1: Extract metadata and counts (no account arrays)
            $metadata = $this->extractMetadata($cleanedText);

            if (!$metadata) {
                throw new Exception('Failed to extract metadata');
            }

            // Stage 2: Extract accounts in batches based on counts
            $activeAccounts = [];
            if (($metadata['active_accounts'] ?? 0) > 0) {
                $activeAccounts = $this->extractAccountsInBatches(
                    $cleanedText,
                    'active',
                    $metadata['active_accounts']
                );
            }

            $closedAccounts = [];
            if (($metadata['closed_accounts'] ?? 0) > 0) {
                $closedAccounts = $this->extractAccountsInBatches(
                    $cleanedText,
                    'closed',
                    $metadata['closed_accounts']
                );
            }

            // Merge all stages
            return array_merge($metadata, [
                'active_accounts_list' => $activeAccounts,
                'closed_accounts_list' => $closedAccounts,
            ]);

        } catch (PrismException $e) {
            Log::error('CIBIL multi-stage extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Unexpected error during CIBIL multi-stage extraction', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    private function buildUserPrompt(string $cleanedText): string
    {
        return "Please analyze the following CIBIL report text and extract all the required information according to the instructions:\n\n" . $cleanedText;
    }

    private function extractMetadata(string $cleanedText): ?array
    {
        try {
            $userPrompt = $this->buildUserPrompt($cleanedText);
            $schema = $this->buildBasicDataSchema();

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withMaxTokens(5000)
                ->withSystemPrompt(view('prompts.cibil-extraction-system'))
                ->withSchema($schema)
                ->withPrompt($userPrompt)
                ->asStructured();

            return $response->structured;
        } catch (Exception $e) {
            Log::error('Metadata extraction failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return null;
        }
    }

    private function extractAccountsInBatches(string $cleanedText, string $accountType, int $totalCount): array
    {
        if ($totalCount === 0) {
            return [];
        }

        // Calculate number of batches needed
        $batchSize = self::ACCOUNTS_PER_BATCH;
        $batches = (int) ceil($totalCount / $batchSize);

        Log::info("Extracting {$accountType} accounts", [
            'total_count' => $totalCount,
            'batch_size' => $batchSize,
            'num_batches' => $batches
        ]);

        $allAccounts = [];

        for ($batch = 0; $batch < $batches; $batch++) {
            $startIndex = $batch * $batchSize;
            $endIndex = min($startIndex + $batchSize, $totalCount);

            $batchAccounts = $this->extractAccountBatch(
                $cleanedText,
                $accountType,
                $startIndex,
                $endIndex
            );

            if ($batchAccounts) {
                $allAccounts = array_merge($allAccounts, $batchAccounts);
            }

            // Small delay to avoid rate limits
            if ($batch < $batches - 1) {
                usleep(500000); // 0.5 second delay
            }
        }

        return $allAccounts;
    }

    private function extractAccountBatch(string $cleanedText, string $accountType, int $startIndex, int $endIndex): array
    {
        try {
            $isActive = ($accountType === 'active');
            $schema = $this->buildAccountBatchSchema($isActive);

            $prompt = "Extract ONLY {$accountType} accounts from position {$startIndex} to {$endIndex}.\n\n" . $cleanedText;

            $response = Prism::structured()
                ->using(Bedrock::KEY, $this->model)
                ->withMaxTokens(4000)
                ->withSystemPrompt(view("prompts.cibil-extract-{$accountType}-accounts"))
                ->withSchema($schema)
                ->withPrompt($prompt)
                ->asStructured();

            return $response->structured['accounts'] ?? [];
        } catch (Exception $e) {
            Log::error("Batch extraction failed for {$accountType} accounts", [
                'error' => $e->getMessage(),
                'start_index' => $startIndex,
                'end_index' => $endIndex,
            ]);
            return [];
        }
    }

    private function buildAccountBatchSchema(bool $isActive): ObjectSchema
    {
        $accountSchema = new ObjectSchema(
            name: $isActive ? 'active_account' : 'closed_account',
            description: 'Account',
            properties: $isActive ? [
                new StringSchema('lender_name', 'Bank name'),
                new StringSchema('account_number', 'Account number'),
                new StringSchema('account_type', 'Type'),
                new StringSchema('ownership', 'Individual/Joint'),
                new StringSchema('date_reported', 'Date reported'),
                new StringSchema('open_date', 'Open date'),
                new StringSchema('last_pay_date', 'Last payment', nullable: true),
                new StringSchema('sanction_amount', 'Sanctioned Rs'),
                new StringSchema('emi', 'EMI Rs'),
                new StringSchema('current_balance', 'Balance Rs'),
                new StringSchema('amount_due', 'Due Rs'),
                new StringSchema('term_months', 'Months'),
                new StringSchema('rate_of_interest', 'Interest %'),
                new StringSchema('payment_history_24_months', 'Payment history: 02-24:STD|01-24:STD'),
                new StringSchema('total_dpd', 'Total DPD'),
            ] : [
                new StringSchema('lender_name', 'Bank name'),
                new StringSchema('account_number', 'Account number'),
                new StringSchema('account_type', 'Type'),
                new StringSchema('ownership', 'Ownership'),
                new StringSchema('loan_acc_open_date', 'Open date'),
                new StringSchema('sanction_amount', 'Amount'),
                new StringSchema('loan_closed_date', 'Close date'),
                new StringSchema('dpd_last_6_months', 'DPD 6M'),
                new StringSchema('dpd_last_12_months', 'DPD 12M'),
                new StringSchema('dpd_last_24_months', 'DPD 24M'),
            ],
            requiredFields: ['lender_name', 'account_number']
        );

        return new ObjectSchema(
            name: 'account_batch',
            description: 'Batch of accounts',
            properties: [
                new ArraySchema(
                    name: 'accounts',
                    description: 'Account list',
                    items: $accountSchema
                )
            ],
            requiredFields: ['accounts']
        );
    }

    private function buildBasicDataSchema(): ObjectSchema
    {
        return new ObjectSchema(
            name: 'cibil_basic_data',
            description: 'Basic CIBIL data - customer info and account details',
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

                // ===== REPORT SUMMARY TABLE =====
                new NumberSchema('active_accounts', 'Count of active accounts'),
                new NumberSchema('closed_accounts', 'Count of closed accounts'),
                new NumberSchema('total_accounts', 'Total number of accounts'),
                new StringSchema('total_loan_outstanding', 'Total loan outstanding amount'),
                new StringSchema('secured_amount', 'Total secured amount'),
                new StringSchema('unsecured_amount', 'Total unsecured amount'),
                new StringSchema('housing_lap_loan', 'Housing/LAP loan amount'),
                new StringSchema('personal_business_loan', 'Personal/Business loan amount'),
                new StringSchema('credit_card', 'Credit card outstanding'),
                new StringSchema('consumer_loan', 'Consumer loan amount'),
                new StringSchema('wo_sett_suit_count', 'Write-off/Settlement/Suit Filed count'),
                new StringSchema('wo_sett_suit_amount', 'Write-off/Settlement amount'),

                // ===== SCORING SUMMARY =====
                new ObjectSchema(
                    name: 'scoring_summary',
                    description: 'Scoring and prediction details',
                    properties: [
                        new StringSchema('dpd_recent_12_months', 'DPD in recent 12 months'),
                        new StringSchema('score_prediction_1_month', 'Expected score in 1 month'),
                        new StringSchema('score_prediction_2_months', 'Expected score in 2 months'),
                    ],
                    requiredFields: ['dpd_recent_12_months', 'score_prediction_1_month', 'score_prediction_2_months']
                ),

                // ===== STEPS/ACTION TO BE TAKEN =====
                new ArraySchema(
                    name: 'action_steps',
                    description: 'Accounts requiring action with overdue details',
                    items: new ObjectSchema(
                        name: 'action_account',
                        description: 'Account with action required',
                        properties: [
                            new StringSchema('lender_name', 'Bank name'),
                            new StringSchema('account_number', 'Account number'),
                            new StringSchema('account_type', 'Account type'),
                            new StringSchema('ownership', 'Ownership'),
                            new StringSchema('date_reported', 'Date reported'),
                            new StringSchema('loan_acc_open_date', 'Account open date'),
                            new StringSchema('sanction_amount', 'Sanction amount'),
                            new StringSchema('emi', 'EMI amount'),
                            new StringSchema('overdue', 'Overdue amount'),
                            new ArraySchema(
                                name: 'action_items',
                                description: 'List of actions to take',
                                items: new StringSchema('action', 'Action description')
                            ),
                        ],
                        requiredFields: ['lender_name', 'account_number', 'account_type', 'ownership', 'date_reported', 'loan_acc_open_date', 'sanction_amount', 'emi', 'overdue']
                    )
                ),

                // ===== OPTION A - NORMAL METHOD =====
                new ObjectSchema(
                    name: 'option_a_normal_method',
                    description: 'Normal method for score improvement',
                    properties: [
                        new ArraySchema(
                            name: 'steps',
                            description: 'Steps with expected scores',
                            items: new ObjectSchema(
                                name: 'step',
                                description: 'Single step',
                                properties: [
                                    new StringSchema('method', 'Step method description'),
                                    new StringSchema('expected_score', 'Expected CIBIL score'),
                                    new StringSchema('expected_duration', 'Expected duration in days'),
                                ],
                                requiredFields: ['method', 'expected_score', 'expected_duration']
                            )
                        ),
                    ],
                    requiredFields: ['steps']
                ),

                // ===== OPTION B - FASTER METHOD =====
                new ObjectSchema(
                    name: 'option_b_faster_method',
                    description: 'Faster method for score improvement',
                    properties: [
                        new ArraySchema(
                            name: 'steps',
                            description: 'Steps with expected scores',
                            items: new ObjectSchema(
                                name: 'step',
                                description: 'Single step',
                                properties: [
                                    new StringSchema('method', 'Step method description'),
                                    new StringSchema('expected_score', 'Expected CIBIL score'),
                                    new StringSchema('expected_duration', 'Expected duration in days'),
                                ],
                                requiredFields: ['method', 'expected_score', 'expected_duration']
                            )
                        ),
                    ],
                    requiredFields: ['steps']
                ),
            ],
            requiredFields: [
                'report_date',
                'cibil_score',
                'name', 'address', 'dob', 'pan', 'gender', 'mobile_phone', 'email',
                'active_accounts', 'closed_accounts', 'total_accounts', 'total_loan_outstanding', 'secured_amount', 'unsecured_amount', 'housing_lap_loan', 'personal_business_loan', 'credit_card', 'consumer_loan', 'wo_sett_suit_count', 'wo_sett_suit_amount',
                'scoring_summary', 'action_steps', 'option_a_normal_method', 'option_b_faster_method',
            ]
        );
    }

    private function preprocessText(string $pdfText): string
    {
        // Remove excessive whitespace and normalize line breaks
        $cleanedText = preg_replace('/\s+/', ' ', $pdfText);
        $cleanedText = preg_replace('/\r\n|\r|\n/', "\n", $cleanedText);

        // Remove common PDF artifacts and control characters
        $cleanedText = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $cleanedText);

        // Normalize common CIBIL report patterns
        $cleanedText = str_replace(['Rs.', 'Rs '], 'Rs. ', $cleanedText);
        $cleanedText = preg_replace('/(\d{2})\/(\d{2})\/(\d{4})/', '$1/$2/$3', $cleanedText);

        // Fix common OCR issues
        $cleanedText = str_replace(['0', 'O'], ['0', 'O'], $cleanedText); // Normalize O/0 confusion
        $cleanedText = preg_replace('/([A-Z]{5})(\d{4})([A-Z])/', '$1$2$3', $cleanedText); // Fix PAN format

        return trim($cleanedText);
    }
}
