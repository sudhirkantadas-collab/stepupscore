<?php

use App\Services\CibilReportProcessor;

describe('CibilReportProcessor - generateImprovements', function () {

    beforeEach(function () {
        $this->processor = new CibilReportProcessor;
    });

    it('generates improvements for high outstanding with overdue', function () {
        $cibilData = [
            'cibil_score' => 650,
            'accounts_list' => [
                [
                    'current_balance' => '80000',
                    'amount_due' => '5000',
                    'account_type' => 'PERSONAL LOAN',
                    'bank_name' => 'HDFC Bank',
                ],
                [
                    'current_balance' => '25000',
                    'amount_due' => '2000',
                    'account_type' => 'CREDIT CARD',
                    'bank_name' => 'ICICI Bank',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        // Test faster method
        expect($improvements['faster_method'])->toBeArray()
            ->and($improvements['faster_method'])->not->toBeEmpty();

        $fasterMethod = $improvements['faster_method'];
        expect($fasterMethod[0])->toHaveKey('action')
            ->and($fasterMethod[0]['action'])->toContain('Pay total overdue ₹7,000')
            ->and($fasterMethod[0])->toHaveKey('score')
            ->and($fasterMethod[0])->toHaveKey('months', 1);

        // Test normal method
        expect($improvements['normal_method'])->toBeArray()
            ->and($improvements['normal_method'])->not->toBeEmpty();

        foreach ($improvements['normal_method'] as $step) {
            expect($step['action'])->toBe('Continue Normal Payment (Regular EMIs as per schedule)')
                ->and($step['score'])->toMatch('/^645-655$/') // ±5 from 650
                ->and($step)->toHaveKey('months');
        }

        // Both methods should have same number of steps
        expect(count($improvements['faster_method']))->toBe(count($improvements['normal_method']));
    });

    it('generates improvements for low outstanding requiring new loan', function () {
        $cibilData = [
            'cibil_score' => 720,
            'accounts_list' => [
                [
                    'current_balance' => '30000',
                    'amount_due' => '0',
                    'account_type' => 'CREDIT CARD',
                    'bank_name' => 'SBI Card',
                ],
                [
                    'current_balance' => '15000',
                    'amount_due' => '0',
                    'account_type' => 'PERSONAL LOAN',
                    'bank_name' => 'Axis Bank',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        // Test faster method suggests new loan
        $fasterMethod = $improvements['faster_method'];
        expect($fasterMethod[0]['action'])->toContain('Take new gold/vehicle loan ₹30,000 (secured)')
            ->and($fasterMethod[0]['score'])->toBe('720-720')
            ->and($fasterMethod[0]['months'])->toBe(1);

        // Test subsequent payment steps
        expect($fasterMethod[1]['action'])->toContain('Pay 30% (₹22,500) of outstanding')
            ->and($fasterMethod[1]['months'])->toBe(2);

        // Test normal method
        foreach ($improvements['normal_method'] as $step) {
            expect($step['action'])->toBe('Continue Normal Payment (Regular EMIs as per schedule)')
                ->and($step['score'])->toMatch('/^715-725$/'); // ±5 from 720
        }
    });

    it('generates improvements for zero outstanding with high overdue', function () {
        $cibilData = [
            'cibil_score' => 580,
            'accounts_list' => [
                [
                    'current_balance' => '0',
                    'amount_due' => '15000',
                    'account_type' => 'PERSONAL LOAN',
                    'bank_name' => 'HDFC Bank',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        $fasterMethod = $improvements['faster_method'];

        // First step should clear overdue
        expect($fasterMethod[0]['action'])->toContain('Pay total overdue ₹15,000')
            ->and($fasterMethod[0]['score'])->toBe('600-610') // 580 + 20-30
            ->and($fasterMethod[0]['months'])->toBe(1);

        // Second step should suggest new loan
        expect($fasterMethod[1]['action'])->toContain('Take new gold/vehicle loan ₹75,000 (secured)')
            ->and($fasterMethod[1]['months'])->toBe(2);

        // Test normal method maintains consistent messaging
        foreach ($improvements['normal_method'] as $step) {
            expect($step['action'])->toBe('Continue Normal Payment (Regular EMIs as per schedule)')
                ->and($step['score'])->toMatch('/^575-585$/'); // ±5 from 580
        }
    });

    it('handles high CIBIL score with sufficient outstanding', function () {
        $cibilData = [
            'cibil_score' => 820,
            'accounts_list' => [
                [
                    'current_balance' => '200000',
                    'amount_due' => '0',
                    'account_type' => 'HOUSING LOAN',
                    'bank_name' => 'SBI',
                ],
                [
                    'current_balance' => '50000',
                    'amount_due' => '0',
                    'account_type' => 'CREDIT CARD',
                    'bank_name' => 'HDFC Bank',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        $fasterMethod = $improvements['faster_method'];

        // No overdue, so should start with payment steps
        expect($fasterMethod[0]['action'])->toContain('Pay 30% (₹75,000) of outstanding')
            ->and($fasterMethod[0]['months'])->toBe(1);

        // Score should cap at 900
        $lastStep = end($fasterMethod);
        expect($lastStep['score'])->toMatch('/^\d+-900$/');

        // Test normal method
        foreach ($improvements['normal_method'] as $step) {
            expect($step['action'])->toBe('Continue Normal Payment (Regular EMIs as per schedule)')
                ->and($step['score'])->toMatch('/^815-825$/'); // ±5 from 820
        }
    });

    it('handles minimum CIBIL score edge case', function () {
        $cibilData = [
            'cibil_score' => 305,
            'accounts_list' => [
                [
                    'current_balance' => '10000',
                    'amount_due' => '5000',
                    'account_type' => 'PERSONAL LOAN',
                    'bank_name' => 'Local Bank',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        // Test normal method doesn't go below 300
        foreach ($improvements['normal_method'] as $step) {
            expect($step['score'])->toMatch('/^300-310$/'); // max(300, 305-5) to 305+5
        }
    });

    it('handles maximum CIBIL score edge case', function () {
        $cibilData = [
            'cibil_score' => 895,
            'accounts_list' => [
                [
                    'current_balance' => '100000',
                    'amount_due' => '0',
                    'account_type' => 'HOUSING LOAN',
                    'bank_name' => 'SBI',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        // Test normal method doesn't go above 900
        foreach ($improvements['normal_method'] as $step) {
            expect($step['score'])->toMatch('/^890-900$/'); // 895-5 to min(900, 895+5)
        }
    });

    it('generates consistent step count between faster and normal methods', function () {
        $testCases = [
            // High outstanding with overdue
            [
                'cibil_score' => 650,
                'accounts_list' => [
                    ['current_balance' => '100000', 'amount_due' => '5000', 'account_type' => 'PERSONAL LOAN'],
                ],
            ],
            // Low outstanding
            [
                'cibil_score' => 700,
                'accounts_list' => [
                    ['current_balance' => '30000', 'amount_due' => '0', 'account_type' => 'CREDIT CARD'],
                ],
            ],
            // Zero outstanding with overdue
            [
                'cibil_score' => 600,
                'accounts_list' => [
                    ['current_balance' => '0', 'amount_due' => '10000', 'account_type' => 'PERSONAL LOAN'],
                ],
            ],
        ];

        foreach ($testCases as $testCase) {
            $result = $this->processor->process($testCase);
            $improvements = $result['improvements'];

            expect(count($improvements['faster_method']))
                ->toBe(count($improvements['normal_method']))
                ->and($improvements['faster_method'])->not->toBeEmpty()
                ->and($improvements['normal_method'])->not->toBeEmpty();
        }
    });

    it('validates improvement structure and data types', function () {
        $cibilData = [
            'cibil_score' => 650,
            'accounts_list' => [
                [
                    'current_balance' => '50000',
                    'amount_due' => '1000',
                    'account_type' => 'PERSONAL LOAN',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        expect($improvements)->toHaveKeys(['faster_method', 'normal_method']);

        // Validate faster method structure
        foreach ($improvements['faster_method'] as $step) {
            expect($step)->toHaveKeys(['action', 'score', 'months'])
                ->and($step['action'])->toBeString()
                ->and($step['score'])->toBeString()->toMatch('/^\d+-\d+$/')
                ->and($step['months'])->toBeInt()->toBeGreaterThan(0);
        }

        // Validate normal method structure
        foreach ($improvements['normal_method'] as $step) {
            expect($step)->toHaveKeys(['action', 'score', 'months'])
                ->and($step['action'])->toBe('Continue Normal Payment (Regular EMIs as per schedule)')
                ->and($step['score'])->toBeString()->toMatch('/^\d+-\d+$/')
                ->and($step['months'])->toBeInt()->toBeGreaterThan(0);
        }
    });

    it('handles empty accounts list', function () {
        $cibilData = [
            'cibil_score' => 600,
            'accounts_list' => [],
        ];

        $result = $this->processor->process($cibilData);
        $improvements = $result['improvements'];

        // Should still generate improvements with new loan strategy
        expect($improvements['faster_method'])->not->toBeEmpty()
            ->and($improvements['normal_method'])->not->toBeEmpty();

        // First step should suggest new loan
        expect($improvements['faster_method'][0]['action'])
            ->toContain('Take new gold/vehicle loan ₹75,000 (secured)');
    });

    it('handles null and invalid data gracefully', function () {
        $result1 = $this->processor->process(null);
        expect($result1)->toBeArray()->toBeEmpty();

        $result2 = $this->processor->process([]);
        expect($result2)->toBeArray()->toBeEmpty();

        $result3 = $this->processor->process(['invalid' => 'data']);
        expect($result3)->toBeArray();

        if (! empty($result3)) {
            expect($result3)->toHaveKey('improvements');
        }
    });

    it('calculates score improvements correctly for faster method', function () {
        $cibilData = [
            'cibil_score' => 600,
            'accounts_list' => [
                [
                    'current_balance' => '100000',
                    'amount_due' => '5000',
                    'account_type' => 'PERSONAL LOAN',
                ],
            ],
        ];

        $result = $this->processor->process($cibilData);
        $fasterMethod = $result['improvements']['faster_method'];

        // First step (overdue clearance): 600 + 20-30 = 620-630
        expect($fasterMethod[0]['score'])->toBe('620-630');

        // Each step should have a valid score format and reasonable progression
        foreach ($fasterMethod as $index => $step) {
            [$minScore, $maxScore] = explode('-', $step['score']);

            expect((int) $minScore)->toBeBetween(300, 900)
                ->and((int) $maxScore)->toBeBetween(300, 900)
                ->and((int) $maxScore)->toBeGreaterThanOrEqual((int) $minScore)
                ->and($step['months'])->toBe($index + 1);
        }
    });

    it('ensures normal method score stays within ±5 range', function () {
        $testScores = [300, 500, 650, 750, 850, 895];

        foreach ($testScores as $score) {
            $cibilData = [
                'cibil_score' => $score,
                'accounts_list' => [
                    ['current_balance' => '50000', 'amount_due' => '0', 'account_type' => 'PERSONAL LOAN'],
                ],
            ];

            $result = $this->processor->process($cibilData);
            $normalMethod = $result['improvements']['normal_method'];

            foreach ($normalMethod as $step) {
                [$minScore, $maxScore] = explode('-', $step['score']);

                expect((int) $minScore)->toBe(max(300, $score - 5))
                    ->and((int) $maxScore)->toBe(min(900, $score + 5));
            }
        }
    });

});
