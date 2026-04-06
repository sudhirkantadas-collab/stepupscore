<?php

use App\Services\CibilReportExtractor;
use App\Services\CibilReportProcessor;
use Illuminate\Support\Facades\Storage;
use Prism\Prism\Enums\FinishReason;
use Prism\Prism\Prism;
use Prism\Prism\Structured\Response as StructuredResponse;
use Prism\Prism\ValueObjects\Meta;
use Prism\Prism\ValueObjects\Usage;

beforeEach(function (): void {
    Storage::fake('local');
});

describe('CibilReportExtractor', function (): void {
    it('extracts data successfully with separate requests', function (): void {
        // Create a fake PDF file
        Storage::put('cibil-reports/test-report.pdf', 'fake pdf content');

        $basicInfoResponse = [
            'report_date' => '15/01/2024',
            'cibil_score' => 750,
            'name' => 'JOHN DOE',
            'address' => '123 Main Street, Mumbai, Maharashtra 400001',
            'dob' => '15/05/1985',
            'pan' => 'ABCDE1234F',
            'gender' => 'MALE',
            'mobile_phone' => '9876543210',
            'email' => 'john.doe@example.com',
        ];

        $accountsResponse = [
            [
                'lender_name' => 'HDFC Bank',
                'account_number' => 'HL123456789',
                'account_type' => 'Home Loan',
                'ownership' => 'Individual',
                'open_date' => '01/06/2020',
                'sanction_amount' => '5000000',
                'current_balance' => '4500000',
                'overdue_amount' => '0',
                'account_status' => 'Active',
            ],
            [
                'lender_name' => 'ICICI Bank',
                'account_number' => 'CC987654321',
                'account_type' => 'Credit Card',
                'ownership' => 'Individual',
                'open_date' => '15/03/2019',
                'sanction_amount' => '200000',
                'current_balance' => '25000',
                'overdue_amount' => '0',
                'account_status' => 'Active',
            ],
        ];

        Prism::fake([
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($basicInfoResponse),
                structured: $basicInfoResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(500, 200),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($accountsResponse),
                structured: $accountsResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(1000, 500),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
        ]);

        $extractor = new CibilReportExtractor;
        $result = $extractor->extractReportData('cibil-reports/test-report.pdf');

        expect($result)->not->toBeNull()
            ->and($result['cibil_score'])->toBe(750)
            ->and($result['name'])->toBe('JOHN DOE')
            ->and($result['pan'])->toBe('ABCDE1234F')
            ->and($result['accounts_list'])->toBeArray()
            ->and($result['accounts_list'])->toHaveCount(2)
            ->and($result['accounts_list'][0]['lender_name'])->toBe('HDFC Bank')
            ->and($result['accounts_list'][1]['account_type'])->toBe('Credit Card');
    });

    it('normalizes accounts list when wrapped in nested structure', function (): void {
        Storage::put('cibil-reports/test-report.pdf', 'fake pdf content');

        $basicInfoResponse = [
            'report_date' => '15/01/2024',
            'cibil_score' => 720,
            'name' => 'JANE SMITH',
            'address' => '456 Park Road, Delhi 110001',
            'dob' => '20/08/1990',
            'pan' => 'FGHIJ5678K',
            'gender' => 'FEMALE',
            'mobile_phone' => '8765432109',
            'email' => 'jane@example.com',
        ];

        // Simulate LLM returning wrapped structure
        $wrappedAccountsResponse = [
            'items' => [
                [
                    'lender_name' => 'SBI',
                    'account_number' => 'PL111222333',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '300000',
                    'current_balance' => '150000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                ],
            ],
        ];

        Prism::fake([
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($basicInfoResponse),
                structured: $basicInfoResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(500, 200),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($wrappedAccountsResponse),
                structured: $wrappedAccountsResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(800, 400),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
        ]);

        $extractor = new CibilReportExtractor;
        $result = $extractor->extractReportData('cibil-reports/test-report.pdf');

        expect($result)->not->toBeNull()
            ->and($result['accounts_list'])->toBeArray()
            ->and($result['accounts_list'])->toHaveCount(1)
            ->and($result['accounts_list'][0]['lender_name'])->toBe('SBI');
    });

    it('handles extraction with no accounts returned', function (): void {
        Storage::put('cibil-reports/test-report.pdf', 'fake pdf content');

        $basicInfoResponse = [
            'report_date' => '15/01/2024',
            'cibil_score' => 700,
            'name' => 'TEST USER',
            'address' => '789 Test Lane',
            'dob' => '01/01/1980',
            'pan' => 'LMNOP9012Q',
            'gender' => 'MALE',
            'mobile_phone' => '7654321098',
            'email' => 'test@example.com',
        ];

        $emptyAccountsResponse = [];

        Prism::fake([
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($basicInfoResponse),
                structured: $basicInfoResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(400, 150),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
            new StructuredResponse(
                steps: collect([]),
                text: json_encode($emptyAccountsResponse),
                structured: $emptyAccountsResponse,
                finishReason: FinishReason::Stop,
                usage: new Usage(600, 300),
                meta: new Meta('test-id', 'amazon.nova-lite-v1:0'),
                additionalContent: [],
            ),
        ]);

        $extractor = new CibilReportExtractor;
        $result = $extractor->extractReportData('cibil-reports/test-report.pdf');

        expect($result)->not->toBeNull()
            ->and($result['cibil_score'])->toBe(700)
            ->and($result['accounts_list'])->toBeArray()
            ->and($result['accounts_list'])->toHaveCount(0);
    });

    it('returns null when PDF file does not exist', function (): void {
        $extractor = new CibilReportExtractor;
        $result = $extractor->extractReportData('non-existent-file.pdf');

        expect($result)->toBeNull();
    });
});

describe('CibilReportProcessor deduplication', function (): void {
    it('removes duplicate accounts with same account number', function (): void {
        $cibilData = [
            'cibil_score' => 750,
            'accounts_list' => [
                [
                    'lender_name' => 'HDFC Bank',
                    'account_number' => 'HL123456789',
                    'account_type' => 'Home Loan',
                    'sanction_amount' => '5000000',
                    'current_balance' => '4500000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                ],
                [
                    'lender_name' => 'HDFC Bank',
                    'account_number' => 'HL123456789', // Duplicate
                    'account_type' => 'Home Loan',
                    'sanction_amount' => '5000000',
                    'current_balance' => '4500000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                    'emi' => '45000', // More complete
                ],
            ],
        ];

        $processor = new CibilReportProcessor;
        $result = $processor->process($cibilData);

        expect($result['active_accounts_list'])->toHaveCount(1)
            ->and($result['active_accounts_list'][0]['emi'])->toBe('45000'); // Kept more complete version
    });

    it('removes duplicates with similar account numbers (OCR errors)', function (): void {
        $cibilData = [
            'cibil_score' => 750,
            'accounts_list' => [
                [
                    'lender_name' => 'ICICI Bank',
                    'account_number' => 'CC98765432100',
                    'account_type' => 'Credit Card',
                    'sanction_amount' => '200000',
                    'current_balance' => '25000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                    'open_date' => '15/03/2019',
                ],
                [
                    'lender_name' => 'ICICI Bank',
                    'account_number' => 'CC987654321O0', // OCR error: 0 vs O
                    'account_type' => 'Credit Card',
                    'sanction_amount' => '200000',
                    'current_balance' => '25000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                    'open_date' => '15/03/2019',
                ],
            ],
        ];

        $processor = new CibilReportProcessor;
        $result = $processor->process($cibilData);

        expect($result['active_accounts_list'])->toHaveCount(1);
    });

    it('handles fuzzy lender name matching', function (): void {
        $cibilData = [
            'cibil_score' => 720,
            'accounts_list' => [
                [
                    'lender_name' => 'HDFC Bank',
                    'account_number' => 'PL111222333',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '300000',
                    'current_balance' => '150000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                    'open_date' => '01/01/2023',
                ],
                [
                    'lender_name' => 'HDFC BANK LTD', // Same bank, different format
                    'account_number' => 'PL111222333',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '300000',
                    'current_balance' => '150000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                    'open_date' => '01/01/2023',
                ],
            ],
        ];

        $processor = new CibilReportProcessor;
        $result = $processor->process($cibilData);

        expect($result['active_accounts_list'])->toHaveCount(1);
    });

    it('categorizes accounts correctly by status', function (): void {
        $cibilData = [
            'cibil_score' => 650,
            'accounts_list' => [
                [
                    'lender_name' => 'Bank A',
                    'account_number' => 'ACC001',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '100000',
                    'current_balance' => '50000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                ],
                [
                    'lender_name' => 'Bank B',
                    'account_number' => 'ACC002',
                    'account_type' => 'Credit Card',
                    'sanction_amount' => '50000',
                    'current_balance' => '0',
                    'overdue_amount' => '0',
                    'account_status' => 'Closed',
                ],
                [
                    'lender_name' => 'Bank C',
                    'account_number' => 'ACC003',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '200000',
                    'current_balance' => '180000',
                    'overdue_amount' => '50000',
                    'account_status' => 'WrittenOff',
                ],
            ],
        ];

        $processor = new CibilReportProcessor;
        $result = $processor->process($cibilData);

        // WrittenOff account with balance goes to both active and negative
        expect($result['active_accounts_list'])->toHaveCount(2) // ACC001 (Active) and ACC003 (WrittenOff with balance)
            ->and($result['closed_accounts_list'])->toHaveCount(1) // ACC002 (Closed with 0 balance)
            ->and($result['negative_accounts_list'])->toHaveCount(1); // ACC003 (WrittenOff)
    });

    it('calculates report summary correctly', function (): void {
        $cibilData = [
            'cibil_score' => 750,
            'accounts_list' => [
                [
                    'lender_name' => 'HDFC',
                    'account_number' => 'HL001',
                    'account_type' => 'Home Loan',
                    'sanction_amount' => '5000000',
                    'current_balance' => '4000000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                ],
                [
                    'lender_name' => 'ICICI',
                    'account_number' => 'CC001',
                    'account_type' => 'Credit Card',
                    'sanction_amount' => '200000',
                    'current_balance' => '50000',
                    'overdue_amount' => '0',
                    'account_status' => 'Active',
                ],
                [
                    'lender_name' => 'SBI',
                    'account_number' => 'PL001',
                    'account_type' => 'Personal Loan',
                    'sanction_amount' => '300000',
                    'current_balance' => '0',
                    'overdue_amount' => '0',
                    'account_status' => 'Closed',
                ],
            ],
        ];

        $processor = new CibilReportProcessor;
        $result = $processor->process($cibilData);

        expect($result['report_summary']['active_accounts'])->toBe(2)
            ->and($result['report_summary']['closed_accounts'])->toBe(1)
            ->and($result['report_summary']['total_accounts'])->toBe(3);
    });
});
