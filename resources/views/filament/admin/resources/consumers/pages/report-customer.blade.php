<x-filament-panels::page>
    @php
        $data = $record->cibil_parse_data;

        // Parse pipe-separated payment history
        $parsePaymentHistory = function($historyStr) {
            if (!$historyStr) return [];
            $items = explode('|', $historyStr);
            $result = [];
            foreach ($items as $item) {
                $parts = explode(':', trim($item));
                if (count($parts) === 2) {
                    $result[] = ['month_year' => $parts[0], 'status' => strtoupper($parts[1])];
                }
            }
            return $result;
        };

        // Calculate score grade and color
        $score = $data['cibil_score'] ?? 0;

        $processedData = $this->getProcessedData();
    @endphp

    <!-- CIBIL Credit Report Analysis & Personal Details -->
    <x-filament::section>
        <x-slot name="heading">
            CIBIL Credit Report Analysis & Personal Details
        </x-slot>

        <x-slot name="description">
            Comprehensive Credit Profile Review - Report Date: {{ $data['report_date'] ?? 'N/A' }}
        </x-slot>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left Column: Personal Details -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Personal Information</h3>

                <div class="grid grid-cols-1 gap-4 mb-6">
                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Full Name</div>
                        <div class="text-sm font-medium text-gray-900">{{ $data['name'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Date of Birth</div>
                        <div class="text-sm font-medium text-gray-900">{{ $data['dob'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Gender</div>
                        <div class="text-sm font-medium text-gray-900">{{ $data['gender'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">PAN Number</div>
                        <div class="text-sm font-medium font-mono text-gray-900">{{ $data['pan'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Mobile Phone</div>
                        <div class="text-sm font-medium text-gray-900">{{ $data['mobile_phone'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Email Address</div>
                        <div class="text-sm font-medium text-gray-900">{{ $data['email'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 mb-1">Complete Address</div>
                        <div class="text-sm font-medium text-gray-900 p-3 bg-gray-50 rounded-lg">{{ $data['address'] ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: CIBIL Score Visualization -->
            <div class="flex flex-col justify-center">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 text-center">CIBIL Score</h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                    <!-- Score Circle Visualization -->
                    <div class="flex justify-center">
                        <div class="relative" style="width: 180px; height: 180px;">
                            <!-- Background Circle -->
                            <svg class="transform -rotate-90 w-full h-full" viewBox="0 0 100 100">
                                <!-- Background track -->
                                <circle cx="50" cy="50" r="45" fill="none" stroke="#e5e7eb" stroke-width="8"/>

                                <!-- Score arc -->
                                @php
                                    $score = $data['cibil_score'] ?? 0;
                                    $percentage = min(100, max(0, ($score - 300) / 600 * 100));
                                    $strokeDasharray = 2 * 3.14159 * 45;
                                    $strokeDashoffset = $strokeDasharray - ($percentage / 100) * $strokeDasharray;

                                    // Dynamic color based on score
                                    $circleColor = $score >= 750 ? '#10b981' : ($score >= 700 ? '#3b82f6' : ($score >= 650 ? '#f59e0b' : '#ef4444'));
                                @endphp
                                <circle
                                    cx="50" cy="50" r="45"
                                    fill="none"
                                    stroke="{{ $circleColor }}"
                                    stroke-width="8"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $strokeDasharray }}"
                                    stroke-dashoffset="{{ $strokeDashoffset }}"
                                    style="transition: stroke-dashoffset 2s ease-in-out;"
                                />
                            </svg>

                            <!-- Score Text in Center -->
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-3xl font-bold" style="color: {{ $circleColor }}">
                                        {{ $data['cibil_score'] ?? 'N/A' }}
                                    </div>
                                    <div class="text-xs text-gray-600">out of 900</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Score Range Information -->
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="text-sm font-medium text-gray-700 mb-3 text-center">Score Range</div>

                        <!-- Compact Score Range List -->
                        <div class="space-y-1.5">
                            @php
                                $userScore = $data['cibil_score'] ?? 300;
                                $ranges = [
                                    ['min' => 300, 'max' => 649, 'label' => 'Poor', 'color' => 'danger'],
                                    ['min' => 650, 'max' => 699, 'label' => 'Fair', 'color' => 'warning'],
                                    ['min' => 700, 'max' => 749, 'label' => 'Good', 'color' => 'info'],
                                    ['min' => 750, 'max' => 900, 'label' => 'Excellent', 'color' => 'success']
                                ];
                            @endphp

                            @foreach($ranges as $range)
                                @php
                                    $isUserRange = $userScore >= $range['min'] && $userScore <= $range['max'];
                                @endphp
                                <div class="flex justify-between items-center p-2 rounded {{ $isUserRange ? 'bg-white border border-' . $range['color'] . '-300 shadow-sm' : 'bg-gray-100' }}">
                                    <div class="flex items-center space-x-2">
                                        <x-filament::badge
                                            :color="$range['color']"
                                            size="xs"
                                            :class="$isUserRange ? 'px-4 ring-1 ring-' . $range['color'] . '-200' : 'px-4'"
                                        >
                                            {{ $range['label'] }}
                                        </x-filament::badge>
                                        <span class="text-xs text-gray-700">
                                            {{ $range['min'] }}-{{ $range['max'] }}
                                        </span>
                                    </div>
                                    @if($isUserRange)
                                        <div class="flex items-center space-x-1">
                                            <span class="text-xs font-bold text-{{ $range['color'] }}-600">{{ $userScore }}</span>
                                            <x-heroicon-o-check-circle class="h-3 w-3 text-{{ $range['color'] }}-500" />
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>

    <!-- Report Summary Stats -->
    <x-filament::section>
        <x-slot name="heading">
            Report Summary
        </x-slot>

        <!-- Account Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-success-50 border border-success-200 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-success-600">{{ $processedData['report_summary']['active_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Active Accounts</div>
            </div>

            <div class="bg-info-50 border border-info-200 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-info-600">{{ $processedData['report_summary']['closed_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Closed Accounts</div>
            </div>

            <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-gray-600">{{ $processedData['report_summary']['total_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Total Accounts</div>
            </div>

            <div class="bg-primary-50 border border-primary-200 rounded-lg p-3 text-center">
                <div class="text-lg font-bold text-primary-600">₹ {{ $processedData['report_summary']['total_loan_outstanding'] ?? 0 }}</div>
                <div class="text-xs text-gray-600">Total Outstanding</div>
            </div>
        </div>

        <!-- Financial Breakdown - More Compact -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Loan Types -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h4 class="text-sm font-semibold text-gray-800 mb-3">Loan Distribution</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Secured Amount</span>
                        <span class="font-bold text-success-600">₹ {{ $processedData['report_summary']['secured_amount'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Unsecured Amount</span>
                        <span class="font-bold text-danger-600">₹ {{ $processedData['report_summary']['unsecured_amount'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Personal/Business</span>
                        <span class="font-bold text-info-600">₹ {{ $processedData['report_summary']['personal_business_loan'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Credit Products -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <h4 class="text-sm font-semibold text-gray-800 mb-3">Credit Products</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Housing/LAP</span>
                        <span class="font-bold text-warning-600">₹ {{ $processedData['report_summary']['housing_lap_loan'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Credit Card</span>
                        <span class="font-bold text-purple-600">₹ {{ $processedData['report_summary']['credit_card'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700">Consumer Loan</span>
                        <span class="font-bold text-gray-600">₹ {{ $processedData['report_summary']['consumer_loan'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Write-off/Settlement Alert (if exists) -->
            @if(($processedData['report_summary']['wo_sett_suit_count'] ?? '0') != '0')
            <div class="bg-danger-50 border border-danger-200 rounded-lg p-4">
                <div class="flex items-start space-x-2">
                    <x-heroicon-o-exclamation-triangle class="h-4 w-4 text-danger-600 flex-shrink-0 mt-0.5" />
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-danger-800">Write-off/Settlement</h4>
                        <p class="text-xs text-danger-700">{{ $processedData['report_summary']['wo_sett_suit_count'] ?? '0' }} accounts affected</p>
                        <div class="text-sm font-bold text-danger-800 mt-1">₹ {{ $processedData['report_summary']['wo_sett_suit_amount'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-success-50 border border-success-200 rounded-lg p-4 flex items-center justify-center">
                <div class="text-center">
                    <x-heroicon-o-check-circle class="h-8 w-8 text-success-600 mx-auto mb-2" />
                    <div class="text-sm font-semibold text-success-800">No Defaults</div>
                    <div class="text-xs text-success-600">Clean Credit History</div>
                </div>
            </div>
            @endif
        </div>
    </x-filament::section>

    <!-- Active Accounts Section -->
    @if(!empty($processedData['active_accounts_list']))
    <x-filament::section>
        <x-slot name="heading">
            Active Accounts - Detailed Information
            <x-filament::badge color="success">
                {{ count($processedData['active_accounts_list']) }} Account{{ count($processedData['active_accounts_list']) > 1 ? 's' : '' }}
            </x-filament::badge>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-success-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">
                            Lender Name<br/>
                            <span class="text-xs font-normal">Account Number</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Account Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Ownership</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Date Reported</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">
                            Int<br/>
                            <span class="text-xs font-normal">Rate (%)</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Open Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Last Pay Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">
                            Sanction Amt<br/>
                            <span class="text-xs font-normal">(Rs.)</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">EMI</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Current Balance</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Amount Overdue</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 uppercase tracking-wider">Term Months</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach($processedData['active_accounts_list'] as $index => $account)
                        @php
                            $paymentHistory = $parsePaymentHistory($account['payment_history_24_months'] ?? '');
                            $hasPaymentHistory = !empty($paymentHistory);
                            // Alternate row colors for different accounts
                            $isEven = $index % 2 == 0;
                            $mainRowBg = $isEven ? 'bg-white' : 'bg-blue-25';
                            $paymentRowBg = $isEven ? 'bg-gray-50' : 'bg-blue-50';
                        @endphp

                        <!-- Main Account Details Row -->
                        <tr class="border-t-2 border-gray-400 {{ $mainRowBg }} hover:bg-gray-100 transition-colors">
                            <!-- Lender Name & Account Number -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ $account['lender_name'] ?? 'N/A' }}</div>
                                <div class="text-xs font-mono text-gray-600">{{ $account['account_number'] ?? 'N/A' }}</div>
                            </td>

                            <!-- Account Type -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <x-filament::badge>
                                    {{ $account['account_type'] ?? 'N/A' }}
                                </x-filament::badge>
                            </td>

                            <!-- Ownership -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['ownership'] ?? 'N/A' }}</td>

                            <!-- Date Reported -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['date_reported'] ?? 'N/A' }}</td>

                            <!-- Interest Rate -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['rate_of_interest'] ?? 'N/A' }}%</td>

                            <!-- Open Date -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['open_date'] ?? 'N/A' }}</td>

                            <!-- Last Payment Date -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['last_pay_date'] ?? 'N/A' }}</td>

                            <!-- Sanction Amount -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-success-600">₹ {{ $account['sanction_amount'] ?? 0 }}</td>

                            <!-- EMI -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-info-600">₹ {{ $account['emi'] ?? 0 }}</td>

                            <!-- Current Balance -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php $balance = ($account['current_balance'] ?? 0); @endphp
                                <span class="text-sm font-medium {{ $balance > 0 ? 'text-warning-600' : 'text-success-600' }}">
                                    ₹ {{ $balance }}
                                </span>
                            </td>

                            <!-- Amount Due -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php $due = ($account['overdue_amount'] ?? 0); @endphp
                                <span class="text-sm font-medium {{ $due > 0 ? 'text-danger-600' : 'text-success-600' }}">
                                    ₹ {{ $due }}
                                </span>
                            </td>

                            <!-- Term Months -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">{{ $account['term_months'] ?? 'N/A' }}</td>
                        </tr>

                        @if($hasPaymentHistory)
                            <!-- Payment History Row -->
                            <tr class="{{ $paymentRowBg }}">
                                <td colspan="12" class="px-6 py-4 border-b border-gray-300">
                                    <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-200">
                                        <div class="flex items-center mb-3">
                                            <div class="text-sm font-semibold text-gray-800 flex items-center">
                                                Payment History
                                            </div>
                                            <div class="flex gap-3 text-xs ml-4">
                                                @php
                                                    $dpdCount = collect($paymentHistory)->where('status', '!=', 'STD')->count();
                                                    $stdCount = collect($paymentHistory)->where('status', 'STD')->count();
                                                @endphp
                                                <x-filament::badge color="success" size="xs" class="px-4">
                                                    Standard: {{ $stdCount }}
                                                </x-filament::badge>
                                                <x-filament::badge color="warning" size="xs" class="px-4">
                                                    DPD: {{ $dpdCount }}
                                                </x-filament::badge>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-12 gap-2 lg:gap-3">
                                            @foreach($paymentHistory as $payment)
                                                <div class="text-center">
                                                    <div class="text-xs text-gray-500 mb-1 font-medium">{{ $payment['month_year'] }}</div>
                                                    @php
                                                        $status = strtolower($payment['status']);
                                                        $badgeColor = match($status) {
                                                            'std' => 'success',
                                                            'sub', 'dbt', 'dpd' => 'warning',
                                                            'loss', 'npa' => 'danger',
                                                            default => 'gray'
                                                        };
                                                    @endphp
                                                    <x-filament::badge :color="$badgeColor" size="xs" class="px-4">
                                                        {{ $payment['status'] }}
                                                    </x-filament::badge>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @else
                            <!-- No Payment History Row -->
                            <tr class="{{ $paymentRowBg }} border-l-4 {{ $isEven ? 'border-l-blue-500' : 'border-l-green-500' }}">
                                <td colspan="12" class="px-6 py-4 border-b border-gray-300">
                                    <div class="bg-gray-100 rounded-lg p-4 text-center">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600 font-medium">No Payment History Available</span>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        <!-- Account Separator (except for last account) -->
                        @if(!$loop->last)
                        <tr>
                            <td colspan="12" class="h-2 bg-gray-200 border-b-2 border-gray-400"></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>        <!-- Payment Legend -->
        <div class="mt-6 p-4 bg-gray-50 rounded-lg">
            <h4 class="text-sm font-semibold text-gray-700 mb-3">Payment Status Legend</h4>
            <div class="flex flex-wrap gap-6 text-xs">
                <div class="flex items-center gap-2">
                    <x-filament::badge color="success" size="xs" class="px-4">STD</x-filament::badge>
                    <span class="text-gray-600">Standard Payment</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-filament::badge color="warning" size="xs" class="px-4">DPD</x-filament::badge>
                    <span class="text-gray-600">Days Past Due/Substandard</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-filament::badge color="danger" size="xs" class="px-4">NPA</x-filament::badge>
                    <span class="text-gray-600">Non-Performing Asset/Loss</span>
                </div>
            </div>
        </div>
    </x-filament::section>
    @endif

    <!-- Closed Accounts Section -->
    @if(isset($processedData['closed_accounts_list']) && is_array($processedData['closed_accounts_list']))
    <x-filament::section>
        <x-slot name="heading">
            Closed Accounts
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge color="gray">
                Top {{ count($processedData['closed_accounts_list']) }} Account{{ count($processedData['closed_accounts_list']) > 1 ? 's' : '' }}
            </x-filament::badge>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lender Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Account Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Account Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Open Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Closed Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sanction Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DPD 6M</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DPD 12M</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">DPD 24M</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($processedData['closed_accounts_list'] as $account)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge>
                                {{ $account['account_type'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $account['loan_acc_open_date'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $account['loan_closed_date'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-success-600">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $dpd6 = $account['dpd_last_6_months'] ?? '0'; @endphp
                            <x-filament::badge :color="$dpd6 == '0' ? 'success' : 'danger'">
                                {{ $dpd6 }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $dpd12 = $account['dpd_last_12_months'] ?? '0'; @endphp
                            <x-filament::badge :color="$dpd12 == '0' ? 'success' : 'danger'">
                                {{ $dpd12 }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php $dpd24 = $account['dpd_last_24_months'] ?? '0'; @endphp
                            <x-filament::badge :color="$dpd24 == '0' ? 'success' : 'danger'">
                                {{ $dpd24 }}
                            </x-filament::badge>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
    @endif

    <!-- Negative Accounts Section -->
    @if(isset($processedData['negative_accounts_list']) && is_array($processedData['negative_accounts_list']) && count($processedData['negative_accounts_list']) > 0)
    <x-filament::section>
        <x-slot name="heading">
            Negative Accounts
        </x-slot>

        <x-slot name="headerEnd">
            <x-filament::badge color="danger">
                {{ count($processedData['negative_accounts_list']) }} Account{{ count($processedData['negative_accounts_list']) > 1 ? 's' : '' }}
            </x-filament::badge>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-danger-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Lender</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Account No.</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Account Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Sanctioned Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Outstanding Balance</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Open Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 uppercase tracking-wider">Close Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($processedData['negative_accounts_list'] as $account)
                    <tr class="hover:bg-danger-25">
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm">
                            <x-filament::badge color="danger">
                                {{ $account['account_status'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-900">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">₹ {{ $account['current_balance'] ?? 0 }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $account['open_date'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900">{{ $account['close_date'] ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
    @endif

    <!-- Scoring Summary Section -->
    @if(isset($processedData['scoring_summary']))
    <x-filament::section>
        <x-slot name="heading">
            Scoring Summary
        </x-slot>

        <div>
            <!-- Compact Score Grid -->
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="p-3 bg-warning-50 rounded-lg">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="text-center">
                            <div class="text-xl font-bold text-warning-600">{{ $data['cibil_score'] ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-600">Current Score</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xs text-warning-700 font-semibold">DPD Analysis</div>
                            <div class="text-xs text-warning-600 mt-1">{{ $processedData['scoring_summary']['dpd_recent_12_months'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                <div class="text-center p-3 bg-success-50 rounded-lg">
                    <div class="text-xl font-bold text-success-600">{{ $processedData['scoring_summary']['score_prediction_1_month'] ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-600">1 Month Prediction</div>
                </div>
                <div class="text-center p-3 bg-info-50 rounded-lg">
                    <div class="text-xl font-bold text-info-600">{{ $processedData['scoring_summary']['score_prediction_2_months'] ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-600">2 Month Prediction</div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex items-start space-x-3">
                    <x-heroicon-o-exclamation-triangle class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" />
                    <div>
                        <h5 class="font-semibold text-red-800 mb-2">Disclaimer</h5>
                        <p class="text-sm text-red-700">
                            Score prediction model takes various factors into consideration. There is every possibility the above score prediction time given may be more or less depending on other factors. In case the customer does not get the desired result STEP UP SCORE will not be held responsible for any situation arising of it.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
    @endif

    <!-- Action Required Accounts Section -->
    @if(isset($processedData['action_steps']) && is_array($processedData['action_steps']))
    <x-filament::section>
        <x-slot name="heading">
            Accounts Requiring Action
        </x-slot>

        <div class="overflow-x-auto border-1 rounded-lg mb-6 border-gray-200">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-danger-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Lender Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Account Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Account Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Sanction Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">EMI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Overdue</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 uppercase tracking-wider">Action Required</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($processedData['action_steps'] as $account)
                    <tr class="{{ $account['overdue_amount'] != '0' ? 'bg-danger-25' : 'hover:bg-gray-50' }}">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge>
                                {{ $account['account_type'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">₹ {{ $account['emi'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">₹ {{ $account['overdue_amount'] ?? 0 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if(isset($account['action_items']) && is_array($account['action_items']))
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach($account['action_items'] as $action)
                                        <li>{{ $action }}</li>
                                    @endforeach
                                </ul>
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Action Instructions -->
        <div>
            <h4 class="text-lg font-semibold text-danger-800 flex items-center underline mb-4">
                <x-heroicon-o-clipboard-document-list class="h-5 w-5 mr-2" />
                Action to be Taken
            </h4>

            <div class="space-y-6">
                <!-- Repayment Instructions -->
                <div class="p-4 bg-blue-50 border-l-4 border-blue-400 rounded-lg">
                    <h5 class="font-semibold text-blue-800 mb-3">Payment Instructions</h5>
                    <ul class="list-disc list-inside space-y-2 text-sm text-blue-700">
                        <li><strong>Contact Branch and repay total overdue including Amount due for the current month.</strong></li>
                        <li class="ml-4 text-blue-600"><em>Example:</em> Overdue till March Rs. 25,000 and April EMI is Rs. 5,000. Then Rs. 30,000 to be paid in APRIL MONTH.</li>
                    </ul>
                </div>

                <!-- Reporting Timeline -->
                <div class="p-4 bg-green-50 border-l-4 border-green-400 rounded-lg">
                    <h5 class="font-semibold text-green-800 mb-3">CIBIL Reporting Timeline</h5>
                    <ul class="list-disc list-inside space-y-2 text-sm text-green-700">
                        <li><strong>Dues paid on or before 15th:</strong> Will be updated possibly in the next 7-10 days of the same month.</li>
                        <li><strong>Dues paid on or before 30th/31st:</strong> Will be updated possibly in the next 7-10 days of the next month.
                            <span class="italic text-green-600">(i.e. due paid on 25 March will be updated in CIBIL report by 5 April - 10 April)</span></li>
                        <li><strong>Delayed Reporting:</strong> In some cases there may be delay in reporting beyond the dates mentioned above. In that case a dispute regarding the same to be issued in CIBIL portal.</li>
                        <li><strong>Post Payment:</strong> On payment and subsequent reporting in CIBIL the Overdue amount will show as 0.</li>
                    </ul>
                </div>

                <!-- Contact Hierarchy -->
                <div class="p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg">
                    <h5 class="font-semibold text-yellow-800 mb-3">Contact Hierarchy for Repayment Information</h5>
                    <div class="space-y-3 text-sm text-yellow-700">
                        <div class="flex items-start">
                            <x-filament::badge color="warning" size="xs" class="mr-2 mt-0.5 px-4">Level 1</x-filament::badge>
                            <span><strong>Contact Branch</strong></span>
                        </div>
                        <div class="flex items-start">
                            <x-filament::badge color="warning" size="xs" class="mr-2 mt-0.5 px-4">Level 2</x-filament::badge>
                            <span><strong>Contact Regional/Zonal Office/Recovery Department</strong></span>
                        </div>
                        <div class="flex items-start">
                            <x-filament::badge color="warning" size="xs" class="mr-2 mt-0.5 px-4">Level 3</x-filament::badge>
                            <span><strong>Contact Toll Free Number and Mail ID</strong></span>
                        </div>
                        <div class="flex items-start">
                            <x-filament::badge color="warning" size="xs" class="mr-2 mt-0.5 px-4">Level 4</x-filament::badge>
                            <span><strong>Contact Nodal Office number and Mail ID</strong></span>
                        </div>
                    </div>
                </div>

                <!-- Dispute Process -->
                <div class="p-4 bg-orange-50 border-l-4 border-orange-400 rounded-lg">
                    <h5 class="font-semibold text-orange-800 mb-3">CIBIL Dispute Process</h5>
                    <ul class="list-disc list-inside space-y-2 text-sm text-orange-700">
                        <li><strong>When to Raise Dispute:</strong> How to raise a dispute in CIBIL after repayment after 7th OR 22nd of the month depending on repayment date.</li>
                        <li><strong>If Dispute is Rejected:</strong> Mail to nodal officer mentioning dispute ID of CIBIL and details of repayment with updated CIBIL report.</li>
                    </ul>
                </div>

                <!-- Important Notice -->
                <div class="p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="flex items-start space-x-3">
                        <x-heroicon-o-exclamation-triangle class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" />
                        <div>
                            <h5 class="font-semibold text-red-800 mb-2">Important Note</h5>
                            <p class="text-sm text-red-700">
                                <strong>NB—DPD (Late payment) if reported correctly in CIBIL cannot be disputed/rectified.</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
    @endif

    <!-- Step Up Scoring Method Section -->
    <x-filament::section>
        <x-slot name="heading">
            Step Up Scoring Method
        </x-slot>

        <div class="mb-6">
            <h3 class="text-lg font-semibold text-primary-700">Current CIBIL Score: {{ $data['cibil_score'] ?? 'N/A' }}</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Option A - Normal Method -->
            @if(isset($processedData['improvements']['normal_method']))
            <x-filament::card>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Normal Method</h3>

                <div class="space-y-4">
                    @foreach($processedData['improvements']['normal_method'] as $index => $step)
                    <div class="border-l-4 border-warning-500 pl-4 py-3 bg-warning-50">
                        <div class="font-semibold text-gray-800">Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</div>
                        <div class="mt-2 space-x-2">
                            <x-filament::badge color="warning">
                                Expected Score: {{ $step['score'] ?? 'N/A' }}
                            </x-filament::badge>
                            <x-filament::badge color="info">
                                Month: {{ $step['months'] ?? 'N/A' }}
                            </x-filament::badge>
                        </div>
                    </div>
                    @endforeach
                </div>
            </x-filament::card>
            @endif

            <!-- Option B - Faster Method -->
            @if(isset($processedData['improvements']['faster_method']))
            <x-filament::card>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Faster Method</h3>

                <div class="space-y-4">
                    @foreach($processedData['improvements']['faster_method'] as $index => $step)
                    <div class="border-l-4 border-success-500 pl-4 py-3 bg-success-50">
                        <div class="font-semibold text-gray-800">Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</div>
                        <div class="mt-2 space-x-2">
                            <x-filament::badge color="success">
                                Expected Score: {{ $step['score'] ?? 'N/A' }}
                            </x-filament::badge>
                            <x-filament::badge color="info">
                                Month: {{ $step['months'] ?? 'N/A' }}
                            </x-filament::badge>
                        </div>
                    </div>
                    @endforeach
                </div>
            </x-filament::card>
            @endif
        </div>
    </x-filament::section>

    <x-filament::card>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Important Disclaimers & Notes</h3>

        <div class="p-6 bg-warning-50 border-l-4 border-warning-400">
            <div class="flex items-start space-x-3 mb-4">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6 text-warning-600 flex-shrink-0 mt-0.5" />
                <div>
                    <h4 class="text-lg font-semibold text-warning-800">Important Disclaimer</h4>
                    <p class="text-sm text-warning-700 mt-2">
                        The above methods are indicative. Scores will definitely increase. The range of score mentioned may vary subject to reporting by Financial Institution/Other circumstances beyond control. Customers are hence advised there is even a possibility the result may not provide the same as indicated above.
                    </p>
                </div>
            </div>

            <div class="space-y-3 text-sm text-gray-700">
                <div class="font-semibold text-gray-800 mb-2">Key Points to Remember:</div>

                <ul class="list-disc list-inside space-y-2 ml-4">
                    <li>It's advisable to pay <strong>Total dues (OD + Int)</strong> and clearing Written off for further loans in future.</li>
                    <li>The updated amount is to be contacted Financial Institution to know this.</li>
                </ul>

                <div class="mt-4">
                    <div class="font-semibold text-gray-800 mb-2">Important Considerations:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li><strong>New Loans Impact:</strong> Any New Loans availed not mentioned in the CIBIL report will vary the Projected scoring model as mentioned above. The above methods may not hold correctly in that case.</li>
                        <li><strong>Report Updates:</strong> Kindly upload the new report once the new availed loans is/are reported in CIBIL.</li>
                        <li><strong>Loan Closures:</strong> Any loans closed and not reported in the above then follow the instructions of reporting the same in dispute section in TU CIBIL and mail the same to banks. It's advised to wait for 15 days for closure to reflect in TU CIBIL. The days mentioned as 15 days is a standard time norm and it may vary from FI to FI.</li>
                    </ul>
                </div>

                <div class="mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <div class="font-semibold text-red-800 mb-2">SUS Platform Disclaimer:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-red-700">
                        <li>SUS will not be held responsible for any variation not reported in CIBIL report as the simulation of score is based on the CIBIL reported.</li>
                        <li>SUS platform to be used as tool to understand and interpret how CIBIL works and CIBIL score can be improved in a fastest time possible depending on profile to profile.</li>
                        <li>There is every possibility that the method mentioned in CIBIL to improve score may not yield result in given timeframe.</li>
                        <li>SUS may advise for Loan repayment and/or purchasing any plan from CIBIL to monitor CIBIL report and score.</li>
                        <li><strong>Independence Notice:</strong> SUS is not any way related to any bank recovery process nor with TU CIBIL. The advises are given solely for Customer beneficial purpose only.</li>
                    </ul>
                </div>

                <div class="mt-4 p-4 bg-white border border-yellow-200 rounded-lg">
                    <div class="font-semibold text-yellow-800 mb-2">⚠️ Payment Security Warning:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-yellow-700">
                        <li>Any payment to CIBIL or FI to be made directly to them ONLY.</li>
                        <li>Neither we ask nor suggest for any payment to FI or CIBIL to be made through any 3rd parties or through us.</li>
                        <li><strong>Fraud Alert:</strong> Kindly do not click on any unverified link for payment purpose. It may be any online fraud/scam.</li>
                    </ul>
                </div>

                <div class="mt-4">
                    <div class="font-semibold text-gray-800 mb-2">General Guidelines:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4">
                        <li>Consistent on-time payments are crucial for maintaining and improving your credit score.</li>
                        <li>Monitor your credit report regularly and dispute any inaccuracies immediately.</li>
                        <li>Score improvements are projections based on current data and may vary based on actual payment behavior.</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-filament>

    <!-- Footer -->
    <div class="text-center text-sm text-gray-500 border-t pt-6 mt-8">
        <p>This report is generated based on CIBIL data as of {{ $data['report_date'] ?? 'N/A' }}</p>
        <p class="mt-1">For any queries, please contact your credit counselor</p>
    </div>
</x-filament-panels::page>
