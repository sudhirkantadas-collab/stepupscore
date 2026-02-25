<x-filament-panels::page>
    @php
        $data = $record->cibil_parse_data;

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
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Personal Information</h3>

                <div class="grid grid-cols-1 gap-4 mb-6">
                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $data['name'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Birth</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $data['dob'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $data['gender'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">PAN Number</div>
                        <div class="text-sm font-medium font-mono text-gray-900 dark:text-white">{{ $data['pan'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mobile Phone</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $data['mobile_phone'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $data['email'] ?? 'N/A' }}</div>
                    </div>

                    <div>
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Complete Address</div>
                        <div class="text-sm font-medium text-gray-900 dark:text-white p-3 bg-gray-50 dark:bg-gray-800 rounded-lg">{{ $data['address'] ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: CIBIL Score Visualization -->
            <div class="flex flex-col justify-center">
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 text-center">CIBIL Score</h3>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center">
                    <!-- Score Circle Visualization -->
                    <div class="flex justify-center">
                        <div class="relative" style="width: 180px; height: 180px;">
                            <!-- Background Circle -->
                            <svg class="transform -rotate-90 w-full h-full" viewBox="0 0 100 100">
                                <!-- Background track -->
                                <circle cx="50" cy="50" r="45" fill="none" class="stroke-gray-200 dark:stroke-gray-700" stroke-width="8"/>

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
                                    <div class="text-xs text-gray-600 dark:text-gray-400">out of 900</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Score Range Information -->
                    <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                        <div class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 text-center">Score Range</div>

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

                            @foreach ($ranges as $range)
                                @php
                                    $isUserRange = $userScore >= $range['min'] && $userScore <= $range['max'];
                                @endphp
                                <div class="flex justify-between items-center p-2 rounded {{ $isUserRange ? 'bg-white dark:bg-gray-900 border border-' . $range['color'] . '-300 shadow-sm' : 'bg-gray-100 dark:bg-gray-700' }}">
                                    <div class="flex items-center space-x-2">
                                        <x-filament::badge
                                            :color="$range['color']"
                                            size="xs"
                                            :class="$isUserRange ? 'px-4 ring-1 ring-' . $range['color'] . '-200' : 'px-4'"
                                        >
                                            {{ $range['label'] }}
                                        </x-filament::badge>
                                        <span class="text-xs text-gray-700 dark:text-gray-300">
                                            {{ $range['min'] }}-{{ $range['max'] }}
                                        </span>
                                    </div>
                                    @if ($isUserRange)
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
            <div class="bg-success-50 dark:bg-success-950/30 border border-success-200 dark:border-success-800 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-success-600 dark:text-success-400">{{ $processedData['report_summary']['active_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Active Accounts</div>
            </div>

            <div class="bg-info-50 dark:bg-info-950/30 border border-info-200 dark:border-info-800 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-info-600 dark:text-info-400">{{ $processedData['report_summary']['closed_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Closed Accounts</div>
            </div>

            <div class="bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg p-3 text-center">
                <div class="text-xl font-bold text-gray-600 dark:text-gray-400">{{ $processedData['report_summary']['total_accounts'] ?? 0 }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Total Accounts</div>
            </div>

            <div class="bg-primary-50 dark:bg-primary-950/30 border border-primary-200 dark:border-primary-800 rounded-lg p-3 text-center">
                <div class="text-lg font-bold text-primary-600 dark:text-primary-400">₹ {{ $processedData['report_summary']['total_loan_outstanding'] ?? 0 }}</div>
                <div class="text-xs text-gray-600 dark:text-gray-400">Total Outstanding</div>
            </div>
        </div>

        <!-- Financial Breakdown - More Compact -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Loan Types -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3">Loan Distribution</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Secured Amount</span>
                        <span class="font-bold text-success-600">₹ {{ $processedData['report_summary']['secured_amount'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Unsecured Amount</span>
                        <span class="font-bold text-danger-600">₹ {{ $processedData['report_summary']['unsecured_amount'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Personal/Business</span>
                        <span class="font-bold text-info-600">₹ {{ $processedData['report_summary']['personal_business_loan'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Credit Products -->
            <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
                <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-200 mb-3">Credit Products</h4>
                <div class="space-y-2">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Housing/LAP</span>
                        <span class="font-bold text-warning-600">₹ {{ $processedData['report_summary']['housing_lap_loan'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Credit Card</span>
                        <span class="font-bold text-purple-600 dark:text-purple-400">₹ {{ $processedData['report_summary']['credit_card'] ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-gray-700 dark:text-gray-300">Consumer Loan</span>
                        <span class="font-bold text-gray-600 dark:text-gray-400">₹ {{ $processedData['report_summary']['consumer_loan'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <!-- Write-off/Settlement Alert (if exists) -->
            @if (($processedData['report_summary']['wo_sett_suit_count'] ?? '0') != '0')
            <div class="bg-danger-50 dark:bg-danger-950/30 border border-danger-200 dark:border-danger-800 rounded-lg p-4">
                <div class="flex items-start space-x-2">
                    <x-heroicon-o-exclamation-triangle class="h-4 w-4 text-danger-600 dark:text-danger-400 flex-shrink-0 mt-0.5" />
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-danger-800 dark:text-danger-300">Write-off/Settlement</h4>
                        <p class="text-xs text-danger-700 dark:text-danger-400">{{ $processedData['report_summary']['wo_sett_suit_count'] ?? '0' }} accounts affected</p>
                        <div class="text-sm font-bold text-danger-800 dark:text-danger-300 mt-1">₹ {{ $processedData['report_summary']['wo_sett_suit_amount'] ?? 0 }}</div>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-success-50 dark:bg-success-950/30 border border-success-200 dark:border-success-800 rounded-lg p-4 flex items-center justify-center">
                <div class="text-center">
                    <x-heroicon-o-check-circle class="h-8 w-8 text-success-600 dark:text-success-400 mx-auto mb-2" />
                    <div class="text-sm font-semibold text-success-800 dark:text-success-300">No Defaults</div>
                    <div class="text-xs text-success-600 dark:text-success-400">Clean Credit History</div>
                </div>
            </div>
            @endif
        </div>
    </x-filament::section>

    <!-- Active Accounts Section -->
    @if (!empty($processedData['active_accounts_list']))
    <x-filament::section>
        <x-slot name="heading">
            Active Accounts - Detailed Information
            <x-filament::badge color="success">
                {{ count($processedData['active_accounts_list']) }} Account{{ count($processedData['active_accounts_list']) > 1 ? 's' : '' }}
            </x-filament::badge>
        </x-slot>

        <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-success-50 dark:bg-success-950/50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">
                            Lender Name<br/>
                            <span class="text-xs font-normal">Account Number</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Account Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Ownership</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Date Reported</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">
                            Int<br/>
                            <span class="text-xs font-normal">Rate (%)</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Open Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Last Pay Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">
                            Sanction Amt<br/>
                            <span class="text-xs font-normal">(Rs.)</span>
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">EMI</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Current Balance</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Amount Overdue</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-success-700 dark:text-success-400 uppercase tracking-wider">Term Months</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900">
                    @foreach ($processedData['active_accounts_list'] as $index => $account)
                        @php
                            $hasPaymentHistory = !empty($account['payment_history']);
                            $isEven = $index % 2 == 0;
                            $mainRowBg = $isEven ? 'bg-white dark:bg-gray-900' : 'bg-gray-50/50 dark:bg-gray-800/50';
                            $paymentRowBg = $isEven ? 'bg-gray-50 dark:bg-gray-800' : 'bg-gray-50 dark:bg-gray-800';
                        @endphp

                        <!-- Main Account Details Row -->
                        <tr class="border-t-2 border-gray-400 dark:border-gray-600 {{ $mainRowBg }} hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-150">
                            <!-- Lender Name & Account Number -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ $account['lender_name'] ?? 'N/A' }}</div>
                                <div class="text-xs font-mono text-gray-600 dark:text-gray-400">{{ $account['account_number'] ?? 'N/A' }}</div>
                            </td>

                            <!-- Account Type -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <x-filament::badge>
                                    {{ $account['account_type'] ?? 'N/A' }}
                                </x-filament::badge>
                            </td>

                            <!-- Ownership -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['ownership'] ?? 'N/A' }}</td>

                            <!-- Date Reported -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['date_reported'] ?? 'N/A' }}</td>

                            <!-- Interest Rate -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['rate_of_interest'] ?? 'N/A' }}%</td>

                            <!-- Open Date -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['open_date'] ?? 'N/A' }}</td>

                            <!-- Last Payment Date -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['last_pay_date'] ?? 'N/A' }}</td>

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
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">{{ $account['term_months'] ?? 'N/A' }}</td>
                        </tr>

                        @if ($hasPaymentHistory)
                            <!-- Payment History Row -->
                            <tr class="{{ $paymentRowBg }}">
                                <td colspan="12" class="px-6 py-4 border-b border-gray-300 dark:border-gray-600">
                                    <div class="bg-white dark:bg-gray-900 rounded-lg p-4 shadow-sm border border-gray-200 dark:border-gray-700">
                                        <div class="flex items-center mb-3">
                                            <div class="text-sm font-semibold text-gray-800 dark:text-gray-200 flex items-center">
                                                Payment History
                                            </div>
                                            <div class="flex gap-3 text-xs ml-4">
                                                <x-filament::badge color="success" size="xs" class="px-4">
                                                    Standard: {{ $account['payment_stats']['std_count'] ?? 0 }}
                                                </x-filament::badge>
                                                <x-filament::badge color="warning" size="xs" class="px-4">
                                                    DPD: {{ $account['payment_stats']['dpd_count'] ?? 0 }}
                                                </x-filament::badge>
                                                @if (($account['payment_stats']['has_recent_dpd'] ?? false))
                                                <x-filament::badge color="danger" size="xs" class="px-4">
                                                    Recent (6M): {{ $account['payment_stats']['dpd_last_6_months'] ?? 0 }}
                                                </x-filament::badge>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-12 gap-2 lg:gap-3">
                                            @foreach ($account['payment_history'] as $payment)
                                                <div class="text-center">
                                                    <div class="text-xs text-gray-500 dark:text-gray-400 mb-1 font-medium">{{ $payment['month'] }}</div>
                                                    <x-filament::badge :color="$payment['badge_color'] ?? 'gray'" size="xs" class="px-4">
                                                        {{ $payment['dpd'] }}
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
                                <td colspan="12" class="px-6 py-4 border-b border-gray-300 dark:border-gray-600">
                                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-center">
                                        <svg class="w-8 h-8 mx-auto text-gray-400 dark:text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">No Payment History Available</span>
                                    </div>
                                </td>
                            </tr>
                        @endif

                        <!-- Account Separator (except for last account) -->
                        @if (!$loop->last)
                        <tr>
                            <td colspan="12" class="h-2 bg-gray-200 dark:bg-gray-600 border-b-2 border-gray-400 dark:border-gray-600"></td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- Payment Legend -->
        <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-800 rounded-lg">
            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3">Payment Status Legend</h4>
            <div class="flex flex-wrap gap-6 text-xs">
                <div class="flex items-center gap-2">
                    <x-filament::badge color="success" size="xs" class="px-4">STD</x-filament::badge>
                    <span class="text-gray-600 dark:text-gray-400">Standard Payment</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-filament::badge color="warning" size="xs" class="px-4">DPD</x-filament::badge>
                    <span class="text-gray-600 dark:text-gray-400">Days Past Due/Substandard</span>
                </div>
                <div class="flex items-center gap-2">
                    <x-filament::badge color="danger" size="xs" class="px-4">NPA</x-filament::badge>
                    <span class="text-gray-600 dark:text-gray-400">Non-Performing Asset/Loss</span>
                </div>
            </div>
        </div>
    </x-filament::section>
    @endif

    <!-- Closed Accounts Section -->
    @if (isset($processedData['closed_accounts_list']) && is_array($processedData['closed_accounts_list']))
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
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Lender Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Account Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Account Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Open Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Closed Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Sanction Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">DPD 6M</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">DPD 12M</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">DPD 24M</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($processedData['closed_accounts_list'] as $account)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700 dark:text-gray-300">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge>
                                {{ $account['account_type'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $account['loan_acc_open_date'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">{{ $account['loan_closed_date'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-success-600">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge :color="($account['payment_stats']['dpd_last_6_months'] ?? 0) == 0 ? 'success' : 'danger'">
                                {{ $account['payment_stats']['dpd_last_6_months'] ?? 0 }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge :color="($account['payment_stats']['dpd_last_12_months'] ?? 0) == 0 ? 'success' : 'danger'">
                                {{ $account['payment_stats']['dpd_last_12_months'] ?? 0 }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge :color="($account['payment_stats']['dpd_last_24_months'] ?? 0) == 0 ? 'success' : 'danger'">
                                {{ $account['payment_stats']['dpd_last_24_months'] ?? 0 }}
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
    @if (isset($processedData['negative_accounts_list']) && is_array($processedData['negative_accounts_list']) && count($processedData['negative_accounts_list']) > 0)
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
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-danger-50 dark:bg-danger-950/50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Lender</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Account No.</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Account Type</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Sanctioned Amount</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Outstanding Balance</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Open Date</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-danger-800 dark:text-danger-400 uppercase tracking-wider">Close Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($processedData['negative_accounts_list'] as $account)
                    <tr class="hover:bg-danger-25 transition-colors duration-150">
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm">
                            <x-filament::badge color="danger">
                                {{ $account['account_status'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">₹ {{ $account['current_balance'] ?? 0 }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">{{ $account['open_date'] ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">{{ $account['close_date'] ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-filament::section>
    @endif

    <!-- Scoring Summary Section -->
    @if (isset($processedData['scoring_summary']))
    <x-filament::section>
        <x-slot name="heading">
            Scoring Summary
        </x-slot>

        <div>
            <!-- Compact Score Grid -->
            <div class="grid grid-cols-3 gap-4 mb-4">
                <div class="p-3 bg-warning-50 dark:bg-warning-950/30 rounded-lg">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="text-center">
                            <div class="text-xl font-bold text-warning-600 dark:text-warning-400">{{ $data['cibil_score'] ?? 'N/A' }}</div>
                            <div class="text-xs text-gray-600 dark:text-gray-400">Current Score</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xs text-warning-700 dark:text-warning-400 font-semibold">DPD Analysis</div>
                            <div class="text-xs text-warning-600 dark:text-warning-500 mt-1">{{ $processedData['scoring_summary']['dpd_recent_12_months'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
                <div class="text-center p-3 bg-success-50 dark:bg-success-950/30 rounded-lg">
                    <div class="text-xl font-bold text-success-600 dark:text-success-400">{{ $processedData['scoring_summary']['score_prediction_1_month'] ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-600 dark:text-gray-400">1 Month Prediction</div>
                </div>
                <div class="text-center p-3 bg-info-50 dark:bg-info-950/30 rounded-lg">
                    <div class="text-xl font-bold text-info-600 dark:text-info-400">{{ $processedData['scoring_summary']['score_prediction_2_months'] ?? 'N/A' }}</div>
                    <div class="text-xs text-gray-600 dark:text-gray-400">2 Month Prediction</div>
                </div>
            </div>

            <!-- Disclaimer -->
            <div class="p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                <div class="flex items-start space-x-3">
                    <x-heroicon-o-exclamation-triangle class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" />
                    <div>
                        <h5 class="font-semibold text-red-800 dark:text-red-300 mb-2">Disclaimer</h5>
                        <p class="text-sm text-red-700 dark:text-red-400">
                            Score prediction model takes various factors into consideration. There is every possibility the above score prediction time given may be more or less depending on other factors. In case the customer does not get the desired result STEP UP SCORE will not be held responsible for any situation arising of it.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </x-filament::section>
    @endif

    <!-- Action Required Accounts Section -->
    @if (isset($processedData['action_steps']) && is_array($processedData['action_steps']))
    <x-filament::section>
        <x-slot name="heading">
            Accounts Requiring Action
        </x-slot>

        <div class="overflow-x-auto border-1 rounded-lg mb-6 border-gray-200 dark:border-gray-700">
            <table class="w-full divide-y divide-gray-200 dark:divide-gray-700">
                <thead class="bg-danger-50 dark:bg-danger-950/50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">Lender Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">Account Number</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">Account Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">Sanction Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">EMI</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-danger-700 dark:text-danger-400 uppercase tracking-wider">Overdue</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($processedData['action_steps'] as $account)
                    <tr class="{{ $account['overdue_amount'] != '0' ? 'bg-danger-25' : 'hover:bg-gray-50 dark:hover:bg-gray-800' }} transition-colors duration-150">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-700 dark:text-gray-300">{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <x-filament::badge>
                                {{ $account['account_type'] ?? 'N/A' }}
                            </x-filament::badge>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">₹ {{ $account['emi'] ?? 0 }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 dark:text-gray-400">₹ {{ $account['overdue_amount'] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Action Instructions -->
        <div>
            <h4 class="text-lg font-semibold text-danger-800 dark:text-danger-300 flex items-center underline mb-4">
                <x-heroicon-o-clipboard-document-list class="h-5 w-5 mr-2" />
                Action to be Taken
            </h4>

            <div class="p-4 bg-red-50 dark:bg-red-900/20 border-l-4 border-red-400 dark:border-red-700 rounded-lg">
                <ul class="list-disc list-inside space-y-2 text-sm text-red-800 dark:text-red-300">
                    <li><strong>To Contact Branch and repay total overdue including Accrued Interest thereon till date.</strong></li>
                    <li class="ml-4 text-red-800 dark:text-red-300"><em>Example -</em> Overdue as per CIBIL Rs. 25,000 and Accrued Interest is Rs. 5,000. Then Rs. 30,000 to be paid as TOTAL Closure balance.</li>
                    <li>TOTAL Dues paid will be updated possibly in the next 15 days.</li>
                    <li>In some cases there may be delay in reporting beyond the days mentioned above. In that case a dispute regarding the same to be issued in CIBIL portal (*****link)</li>
                    <li>On payment and subsequent reporting in CIBIL the Overdue amount will show as 0 and written Off/Settled will get removed from CREDIT FACILITY STATUS.</li>
                    <li class="mt-4"><strong>To Know the repayment amount and mode of payment</strong>
                        <ul class="list-none ml-6 mt-2 space-y-1">
                            <li>Level 1 - Contact Branch</li>
                            <li>Level 2 - Contact Regional/Zonal Office/Recovery Department</li>
                            <li>Level 3 - Contact Toll Free Number and Mail ID -</li>
                            <li>Level 4 - Contact Nodal Office number and Mail ID -</li>
                        </ul>
                    </li>
                    <li class="italic">How to raise a dispute in CIBIL after repayment after 15 days of the month.*****link</li>
                    <li class="italic">In case dispute is rejected then mail to nodal officer mentioning dispute ID of CIBIL and details of repayment with updated CIBIL report.</li>
                </ul>
                <div class="flex items-start space-x-3 mt-4 border-t border-red-200 dark:border-red-800 pt-4">
                    <x-heroicon-o-exclamation-triangle class="h-5 w-5 text-red-600 flex-shrink-0 mt-0.5" />
                    <div>
                        <h5 class="font-semibold text-red-800 dark:text-red-300 mb-2">Important Note</h5>
                        <p class="text-sm text-red-700 dark:text-red-400">
                            <strong>NB—DPD (Late payment) if reported correctly in CIBIL cannot be disputed/rectified.</strong>
                        </p>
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
            <h3 class="text-lg font-semibold text-primary-700 dark:text-primary-400">Current CIBIL Score: {{ $data['cibil_score'] ?? 'N/A' }}</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Option A - Normal Method -->
            @if (isset($processedData['improvements']['normal_method']))
            <x-filament::card>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Normal Method</h3>

                <div class="space-y-4">
                    @foreach ($processedData['improvements']['normal_method'] as $index => $step)
                    <div class="border-l-4 border-warning-500 pl-4 py-3 bg-warning-50 dark:bg-warning-950/30">
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</div>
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
            @if (isset($processedData['improvements']['faster_method']))
            <x-filament::card>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Faster Method</h3>

                <div class="space-y-4">
                    @foreach ($processedData['improvements']['faster_method'] as $index => $step)
                    <div class="border-l-4 border-success-500 pl-4 py-3 bg-success-50 dark:bg-success-950/30">
                        <div class="font-semibold text-gray-800 dark:text-gray-200">Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</div>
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
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4">Important Disclaimers & Notes</h3>

        <div class="p-6 bg-warning-50 dark:bg-warning-950/30 border-l-4 border-warning-400 dark:border-warning-600">
            <div class="flex items-start space-x-3 mb-4">
                <x-heroicon-o-exclamation-triangle class="h-6 w-6 text-warning-600 dark:text-warning-400 flex-shrink-0 mt-0.5" />
                <div>
                    <h4 class="text-lg font-semibold text-warning-800 dark:text-warning-300">Important Disclaimer</h4>
                    <p class="text-sm text-warning-700 dark:text-warning-400 mt-2">
                        The above methods are indicative. Scores will definitely increase. The range of score mentioned may vary subject to reporting by Financial Institution/Other circumstances beyond control. Customers are hence advised there is even a possibility the result may not provide the same as indicated above.
                    </p>
                </div>
            </div>

            <div class="space-y-3 text-sm text-gray-700 dark:text-gray-300">
                <div class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Key Points to Remember:</div>

                <ul class="list-disc list-inside space-y-2 ml-4 text-gray-700 dark:text-gray-300">
                    <li>It's advisable to pay <strong>Total dues (OD + Int)</strong> and clearing Written off for further loans in future.</li>
                    <li>The updated amount is to be contacted Financial Institution to know this.</li>
                </ul>

                <div class="mt-4">
                    <div class="font-semibold text-gray-800 dark:text-gray-200 mb-2">Important Considerations:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-gray-700 dark:text-gray-300">
                        <li><strong>New Loans Impact:</strong> Any New Loans availed not mentioned in the CIBIL report will vary the Projected scoring model as mentioned above. The above methods may not hold correctly in that case.</li>
                        <li><strong>Report Updates:</strong> Kindly upload the new report once the new availed loans is/are reported in CIBIL.</li>
                        <li><strong>Loan Closures:</strong> Any loans closed and not reported in the above then follow the instructions of reporting the same in dispute section in TU CIBIL and mail the same to banks. It's advised to wait for 15 days for closure to reflect in TU CIBIL. The days mentioned as 15 days is a standard time norm and it may vary from FI to FI.</li>
                    </ul>
                </div>

                <div class="mt-4 p-4 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg">
                    <div class="font-semibold text-red-800 dark:text-red-300 mb-2">SUS Platform Disclaimer:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-red-700 dark:text-red-400">
                        <li>SUS will not be held responsible for any variation not reported in CIBIL report as the simulation of score is based on the CIBIL reported.</li>
                        <li>SUS platform to be used as tool to understand and interpret how CIBIL works and CIBIL score can be improved in a fastest time possible depending on profile to profile.</li>
                        <li>There is every possibility that the method mentioned in CIBIL to improve score may not yield result in given timeframe.</li>
                        <li>SUS may advise for Loan repayment and/or purchasing any plan from CIBIL to monitor CIBIL report and score.</li>
                        <li><strong>Independence Notice:</strong> SUS is not any way related to any bank recovery process nor with TU CIBIL. The advises are given solely for Customer beneficial purpose only.</li>
                    </ul>
                </div>

                <div class="mt-4 p-4 bg-white dark:bg-gray-900 border border-yellow-200 dark:border-yellow-700 rounded-lg">
                    <div class="font-semibold text-yellow-800 dark:text-yellow-300 mb-2">⚠️ Payment Security Warning:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-yellow-700 dark:text-yellow-400">
                        <li>Any payment to CIBIL or FI to be made directly to them ONLY.</li>
                        <li>Neither we ask nor suggest for any payment to FI or CIBIL to be made through any 3rd parties or through us.</li>
                        <li><strong>Fraud Alert:</strong> Kindly do not click on any unverified link for payment purpose. It may be any online fraud/scam.</li>
                    </ul>
                </div>

                <div class="mt-4">
                    <div class="font-semibold text-gray-800 dark:text-gray-200 mb-2">General Guidelines:</div>
                    <ul class="list-disc list-inside space-y-2 ml-4 text-gray-700 dark:text-gray-300">
                        <li>Consistent on-time payments are crucial for maintaining and improving your credit score.</li>
                        <li>Monitor your credit report regularly and dispute any inaccuracies immediately.</li>
                        <li>Score improvements are projections based on current data and may vary based on actual payment behavior.</li>
                    </ul>
                </div>
            </div>
        </div>
    </x-filament::card>

    <!-- Footer -->
    <div class="text-center text-sm text-gray-500 dark:text-gray-400 border-t dark:border-gray-700 pt-6 mt-8">
        <p>This report is generated based on CIBIL data as of {{ $data['report_date'] ?? 'N/A' }}</p>
        <p class="mt-1">For any queries, please contact your credit counselor</p>
    </div>
</x-filament-panels::page>
