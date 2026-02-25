@php
    $data = $record->cibil_parse_data;

    // Calculate score grade and color
    $score = $data['cibil_score'] ?? 0;
    $scoreGrade = $score >= 750 ? 'Excellent' : ($score >= 700 ? 'Good' : ($score >= 650 ? 'Fair' : 'Poor'));

    $rupeeSymbol = '₹';
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>CIBIL Credit Report - {{ $data['name'] ?? 'Customer' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans;
            font-size: 11px;
            line-height: 1.5;
            color: #1f2937;
            background: white;
        }

        @page {
            margin: 1cm;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 10px;
        }

        /* --- Page Break Strategy --- */
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        .section-title { page-break-after: avoid; }
        .section-breakable { page-break-inside: auto; }
        .page-break-before { page-break-before: always; }
        .keep-together { page-break-inside: avoid; }

        /* --- Header --- */
        .header {
            text-align: center;
            border-top: 4px solid #16a34a;
            padding: 18px 0 14px 0;
            margin-bottom: 18px;
            border-bottom: 1px solid #e5e7eb;
        }

        .header h1 {
            font-size: 22px;
            color: #16a34a;
            margin-bottom: 4px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header p {
            font-size: 11px;
            color: #6b7280;
        }

        /* --- Section --- */
        .section {
            margin-bottom: 22px;
            page-break-inside: avoid;
        }

        .section-title {
            background: #ffffff;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 13px;
            color: #1f2937;
            border: 1px solid #e5e7eb;
            border-left: 4px solid #16a34a;
            margin-bottom: 10px;
            border-radius: 3px;
        }

        /* --- Score Box --- */
        .score-box {
            padding: 16px;
            margin: 0;
            text-align: center;
            border-radius: 3px;
        }

        .score-box-excellent {
            background: #dcfce7;
            border: 3px solid #16a34a;
        }
        .score-box-good {
            background: #dbeafe;
            border: 3px solid #2563eb;
        }
        .score-box-fair {
            background: #fef3c7;
            border: 3px solid #d97706;
        }
        .score-box-poor {
            background: #fee2e2;
            border: 3px solid #dc2626;
        }

        .score-number {
            font-size: 36px;
            font-weight: bold;
        }
        .score-number-excellent { color: #16a34a; }
        .score-number-good { color: #2563eb; }
        .score-number-fair { color: #d97706; }
        .score-number-poor { color: #dc2626; }

        .score-label {
            font-size: 11px;
            color: #4b5563;
            margin-top: 4px;
        }

        /* --- Grid Layouts --- */
        .grid-2 {
            display: table;
            width: 100%;
        }

        .grid-2 .col {
            display: table-cell;
            width: 50%;
            padding: 5px 8px;
            vertical-align: top;
        }

        .grid-3 {
            display: table;
            width: 100%;
        }

        .grid-3 .col {
            display: table-cell;
            width: 33.33%;
            padding: 10px;
            text-align: left;
            border: 1px solid #e5e7eb;
            vertical-align: top;
            font-size: 10px;
        }

        /* --- Tables --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 10px;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 6px 5px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f0fdf4;
            font-weight: bold;
            color: #16a34a;
            border: 1px solid #d1d5db;
        }

        table.active-accounts-table {
            font-size: 9px;
        }

        /* --- Status Classes --- */
        .overdue {
            color: #dc2626;
            font-weight: bold;
        }

        .clean {
            color: #059669;
        }

        .warning-row {
            background: #fef2f2;
        }

        /* --- Steps Layout --- */
        .steps-container {
            display: table;
            width: 100%;
        }

        .step-column {
            display: table-cell;
            width: 50%;
            padding: 0 8px;
            vertical-align: top;
        }

        .step-box {
            border: 1px solid #d1d5db;
            padding: 12px;
            margin-bottom: 10px;
            border-radius: 3px;
        }

        .step-header {
            font-weight: bold;
            text-align: center;
            padding: 8px;
            margin-bottom: 10px;
            font-size: 12px;
            border-radius: 3px;
        }

        .normal-method {
            background: #fff7ed;
            border-color: #ea580c;
        }

        .faster-method {
            background: #f0fdf4;
            border-color: #16a34a;
        }

        .step-item {
            margin-bottom: 10px;
            padding: 8px 8px 8px 10px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 3px;
            font-size: 10px;
        }

        .step-number {
            display: inline-block;
            width: 22px;
            height: 22px;
            text-align: center;
            line-height: 22px;
            font-weight: bold;
            font-size: 11px;
            border-radius: 50%;
            margin-right: 6px;
        }

        .step-number-normal {
            background: #fed7aa;
            color: #ea580c;
        }

        .step-number-faster {
            background: #bbf7d0;
            color: #16a34a;
        }

        /* --- Score Predictions --- */
        .score-prediction {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .prediction-item {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 12px 10px;
            vertical-align: middle;
        }

        .prediction-current {
            background: #fef3c7;
            border: 2px solid #f59e0b;
        }

        .prediction-1month {
            background: #dcfce7;
            border: 2px solid #16a34a;
        }

        .prediction-2month {
            background: #dbeafe;
            border: 2px solid #2563eb;
        }

        .prediction-score {
            font-size: 22px;
            font-weight: bold;
        }

        .prediction-label {
            font-size: 10px;
            color: #4b5563;
            margin-bottom: 4px;
        }

        /* --- Report Summary Stats --- */
        .stat-cell {
            text-align: center;
            padding: 12px 8px;
        }
        .stat-value {
            font-size: 16px;
            font-weight: bold;
            color: #1f2937;
        }
        .stat-label {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        /* --- Action Box --- */
        .action-box {
            margin-top: 18px;
            padding: 15px;
            border: 1px solid #e5e7eb;
            border-left: 6px solid #dc2626;
            background: #fef2f2;
            border-radius: 3px;
        }

        .action-box h4 {
            margin-bottom: 10px;
            color: #dc2626;
            font-size: 12px;
        }

        .action-box ul {
            margin-left: 20px;
            line-height: 1.6;
        }

        .action-box .nb-note {
            text-align: center;
            font-weight: bold;
            background: #fee2e2;
            padding: 8px;
            margin-top: 14px;
            border-radius: 3px;
            color: #dc2626;
            font-size: 10px;
        }

        /* --- Notes / Disclaimers --- */
        .notes {
            background: #fffbeb;
            border: 1px solid #f59e0b;
            padding: 15px;
            margin-top: 18px;
            border-radius: 3px;
        }

        .notes-section {
            margin-bottom: 14px;
            padding-bottom: 14px;
            border-bottom: 1px solid #fde68a;
        }

        .notes-section:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .notes-section-title {
            font-weight: bold;
            font-size: 11px;
            color: #92400e;
            margin-bottom: 6px;
        }

        .notes ul {
            margin-left: 20px;
        }

        .notes li {
            margin-bottom: 6px;
        }

        /* --- Footer --- */
        .footer {
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 12px;
            margin-top: 24px;
            font-size: 9px;
            color: #9ca3af;
        }

        .footer .confidential {
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        /* --- Page Break Utility --- */
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>CIBIL CREDIT REPORT ANALYSIS</h1>
            <p>Comprehensive Credit Profile Review &middot; Report Date: {{ $data['report_date'] ?? 'N/A' }}</p>
        </div>

        <!-- Combined Personal Details & Score Section -->
        <div class="section">
            <div class="section-title">PERSONAL INFORMATION & CIBIL SCORE</div>
            <div class="grid-2">
                <div class="col">
                    <table style="width: 100%; font-size: 11px; border-collapse: collapse;">
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">Full Name</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['name'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">Date of Birth</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['dob'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">Gender</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['gender'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">PAN Number</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['pan'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">Mobile Phone</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['mobile_phone'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">Email Address</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: 1px solid #f3f4f6; border-top: none; border-left: none; border-right: none;">{{ $data['email'] ?? 'N/A' }}</td>
                        </tr>
                        <tr>
                            <td style="padding: 5px 8px; color: #6b7280; width: 35%; border-bottom: none; border-top: none; border-left: none; border-right: none;">Complete Address</td>
                            <td style="padding: 5px 8px; font-weight: bold; border-bottom: none; border-top: none; border-left: none; border-right: none;">{{ $data['address'] ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
                <div class="col">
                    @php
                        $gradeClass = strtolower($scoreGrade);
                    @endphp
                    <div class="score-box score-box-{{ $gradeClass }}">
                        <div class="score-number score-number-{{ $gradeClass }}">{{ $data['cibil_score'] ?? 'N/A' }}</div>
                        <div class="score-label">CIBIL Score out of 900 &middot; Grade: <strong>{{ $scoreGrade }}</strong></div>
                    </div>
                    <div style="margin-top: 12px; border: 1px solid #e5e7eb; border-radius: 3px; overflow: hidden;">
                        <div style="padding: 6px 10px; background: #f9fafb; font-weight: bold; font-size: 10px; color: #4b5563; border-bottom: 1px solid #e5e7eb;">Score Ranges</div>
                        @php
                            $userScore = $data['cibil_score'] ?? 300;
                            $ranges = [
                                ['min' => 300, 'max' => 649, 'label' => 'Poor', 'color' => '#dc2626'],
                                ['min' => 650, 'max' => 699, 'label' => 'Fair', 'color' => '#d97706'],
                                ['min' => 700, 'max' => 749, 'label' => 'Good', 'color' => '#2563eb'],
                                ['min' => 750, 'max' => 900, 'label' => 'Excellent', 'color' => '#16a34a']
                            ];
                        @endphp
                        <table style="width: 100%; font-size: 10px; border-collapse: collapse; margin-bottom: 0;">
                            @foreach ($ranges as $range)
                                @php $isUserRange = $userScore >= $range['min'] && $userScore <= $range['max']; @endphp
                                <tr style="{{ $isUserRange ? 'background: #f0fdf4; font-weight: bold;' : '' }}">
                                    <td style="padding: 4px 10px; border: none; border-bottom: 1px solid #f3f4f6; color: {{ $range['color'] }}; width: 30%;">{{ $range['label'] }}</td>
                                    <td style="padding: 4px 10px; border: none; border-bottom: 1px solid #f3f4f6; width: 40%;">{{ $range['min'] }} &ndash; {{ $range['max'] }}</td>
                                    <td style="padding: 4px 10px; border: none; border-bottom: 1px solid #f3f4f6; width: 30%; text-align: right;">
                                        @if ($isUserRange)
                                            <span style="color: #16a34a; font-weight: bold;">Your Score</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Report Summary Section -->
        <div class="section">
            <div class="section-title">REPORT SUMMARY</div>

            <!-- Account Stats Row -->
            <table style="margin-bottom: 15px;">
                <tr>
                    <td class="stat-cell" style="background: #f0fdf4;">
                        <div class="stat-label">Active Accounts</div>
                        <div class="stat-value" style="color: #16a34a;">{{ $processedData['report_summary']['active_accounts'] ?? 0 }}</div>
                    </td>
                    <td class="stat-cell" style="background: #eff6ff;">
                        <div class="stat-label">Closed Accounts</div>
                        <div class="stat-value" style="color: #2563eb;">{{ $processedData['report_summary']['closed_accounts'] ?? 0 }}</div>
                    </td>
                    <td class="stat-cell" style="background: #f9fafb;">
                        <div class="stat-label">Total Accounts</div>
                        <div class="stat-value">{{ $processedData['report_summary']['total_accounts'] ?? 0 }}</div>
                    </td>
                    <td class="stat-cell" style="background: #fdf2f8;">
                        <div class="stat-label">Total Outstanding</div>
                        <div class="stat-value" style="color: #be185d;">{{ $rupeeSymbol }} {{ $processedData['report_summary']['total_loan_outstanding'] ?? '0' }}</div>
                    </td>
                </tr>
            </table>

            <!-- Financial Breakdown -->
            <div class="grid-3">
                <div class="col" style="background: #fafafa; border-radius: 3px;">
                    <strong style="color: #16a34a; font-size: 11px;">Loan Distribution</strong><br><br>
                    <span style="color: #6b7280;">Secured Amount:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['secured_amount'] ?? '0' }}</strong><br><br>
                    <span style="color: #6b7280;">Unsecured Amount:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['unsecured_amount'] ?? '0' }}</strong><br><br>
                    <span style="color: #6b7280;">Personal/Business:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['personal_business_loan'] ?? '0' }}</strong>
                </div>
                <div class="col" style="background: #fafafa; border-radius: 3px;">
                    <strong style="color: #16a34a; font-size: 11px;">Credit Products</strong><br><br>
                    <span style="color: #6b7280;">Housing/LAP:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['housing_lap_loan'] ?? '0' }}</strong><br><br>
                    <span style="color: #6b7280;">Credit Card:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['credit_card'] ?? '0' }}</strong><br><br>
                    <span style="color: #6b7280;">Consumer Loan:</span><br>
                    <strong>{{ $rupeeSymbol }} {{ $processedData['report_summary']['consumer_loan'] ?? '0' }}</strong>
                </div>
                <div class="col" style="border-radius: 3px;">
                    @if (($processedData['report_summary']['wo_sett_suit_count'] ?? '0') != '0')
                        <strong style="color: #dc2626; font-size: 11px;">Write-off / Settlement</strong><br><br>
                        <span style="color: #6b7280;">Accounts Affected:</span><br>
                        <strong style="color: #dc2626;">{{ $processedData['report_summary']['wo_sett_suit_count'] ?? '0' }}</strong><br><br>
                        <span style="color: #6b7280;">Amount:</span><br>
                        <strong style="color: #dc2626;">{{ $rupeeSymbol }} {{ $processedData['report_summary']['wo_sett_suit_amount'] ?? '0' }}</strong>
                    @else
                        <div style="background: #f0fdf4; padding: 10px; border-radius: 3px; text-align: center;">
                            <strong style="color: #059669; font-size: 11px;">No Defaults</strong><br><br>
                            <span style="color: #059669;">Clean Credit History</span><br>
                            <span style="color: #6b7280; font-size: 9px;">All accounts in good standing</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Active Accounts Section -->
        @if (!empty($processedData['active_accounts_list']))
        <div class="section section-breakable">
            <div class="section-title">ACTIVE ACCOUNTS &mdash; DETAILED INFORMATION ({{ count($processedData['active_accounts_list']) }} Account{{ count($processedData['active_accounts_list']) > 1 ? 's' : '' }})</div>
            <table class="active-accounts-table">
                <thead>
                    <tr>
                        <th>Lender Name<br>Account Number</th>
                        <th>Account Type</th>
                        <th>Ownership</th>
                        <th>Date Reported</th>
                        <th>Interest Rate</th>
                        <th>Open Date</th>
                        <th>Last Pay Date</th>
                        <th>Sanction Amount</th>
                        <th>EMI</th>
                        <th>Current Balance</th>
                        <th>Amount Overdue</th>
                        <th>Term (Months)</th>
                        <th>Payment History Summary</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($processedData['active_accounts_list'] as $index => $account)
                    <tr style="{{ $index % 2 != 0 ? 'background: #f9fafb;' : '' }}">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}<br><small style="color: #6b7280;">{{ $account['account_number'] ?? 'N/A' }}</small></td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td>{{ $account['ownership'] ?? 'N/A' }}</td>
                        <td>{{ $account['date_reported'] ?? 'N/A' }}</td>
                        <td>{{ $account['rate_of_interest'] ?? 'N/A' }}%</td>
                        <td>{{ $account['open_date'] ?? 'N/A' }}</td>
                        <td>{{ $account['last_pay_date'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? '0' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['emi'] ?? '0' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['current_balance'] ?? '0' }}</td>
                        <td class="{{ ($account['overdue_amount'] ?? 0) > 0 ? 'overdue' : 'clean' }}">{{ $rupeeSymbol }} {{ $account['overdue_amount'] ?? '0' }}</td>
                        <td>{{ $account['term_months'] ?? 'N/A' }}</td>
                        <td style="font-size: 8px;">
                            @if (!empty($account['payment_history']))
                                STD: {{ $account['payment_stats']['std_count'] ?? 0 }}<br>
                                DPD: {{ $account['payment_stats']['dpd_count'] ?? 0 }}<br>
                                @if (($account['payment_stats']['has_recent_dpd'] ?? false))
                                <strong class="overdue">6M: {{ $account['payment_stats']['dpd_last_6_months'] ?? 0 }}</strong><br>
                                @endif
                                Total: {{ $account['payment_stats']['total_payments'] ?? 0 }}
                            @else
                                No Payment History
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Closed Accounts Section -->
        @if (isset($processedData['closed_accounts_list']) && is_array($processedData['closed_accounts_list']) && count($processedData['closed_accounts_list']) > 0)
        <div class="section section-breakable">
            <div class="section-title">CLOSED ACCOUNTS (Top {{ count($processedData['closed_accounts_list']) }})</div>
            <table>
                <thead>
                    <tr>
                        <th>Lender Name</th>
                        <th>Account Number</th>
                        <th>Account Type</th>
                        <th>Ownership</th>
                        <th>Open Date</th>
                        <th>Closed Date</th>
                        <th>Sanction Amount</th>
                        <th>DPD 6M</th>
                        <th>DPD 12M</th>
                        <th>DPD 24M</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($processedData['closed_accounts_list'] as $index => $account)
                    <tr style="{{ $index % 2 != 0 ? 'background: #f9fafb;' : '' }}">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td>{{ $account['ownership'] ?? 'N/A' }}</td>
                        <td>{{ $account['loan_acc_open_date'] ?? 'N/A' }}</td>
                        <td>{{ $account['loan_closed_date'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? '0' }}</td>
                        <td>{{ $account['payment_stats']['dpd_last_6_months'] ?? 0 }}</td>
                        <td>{{ $account['payment_stats']['dpd_last_12_months'] ?? 0 }}</td>
                        <td>{{ $account['payment_stats']['dpd_last_24_months'] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Negative Accounts Section -->
        @if (isset($processedData['negative_accounts_list']) && is_array($processedData['negative_accounts_list']) && count($processedData['negative_accounts_list']) > 0)
        <div class="section">
            <div class="section-title" style="border-left-color: #dc2626;">NEGATIVE ACCOUNTS ({{ count($processedData['negative_accounts_list']) }} Account{{ count($processedData['negative_accounts_list']) > 1 ? 's' : '' }})</div>
            <table>
                <thead>
                    <tr>
                        <th style="background: #fef2f2; color: #dc2626;">Lender Name</th>
                        <th style="background: #fef2f2; color: #dc2626;">Account No.</th>
                        <th style="background: #fef2f2; color: #dc2626;">Account Type</th>
                        <th style="background: #fef2f2; color: #dc2626;">Status</th>
                        <th style="background: #fef2f2; color: #dc2626;">Sanctioned Amount</th>
                        <th style="background: #fef2f2; color: #dc2626;">Outstanding Balance</th>
                        <th style="background: #fef2f2; color: #dc2626;">Open Date</th>
                        <th style="background: #fef2f2; color: #dc2626;">Close Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($processedData['negative_accounts_list'] as $index => $account)
                    <tr class="warning-row">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td class="overdue">{{ $account['account_status'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['current_balance'] ?? 0 }}</td>
                        <td>{{ $account['open_date'] ?? 'N/A' }}</td>
                        <td>{{ $account['close_date'] ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Action Required Accounts Section -->
        @if (isset($processedData['action_steps']) && is_array($processedData['action_steps']))
        <div class="section page-break">
            <div class="section-title" style="border-left-color: #dc2626;">ACCOUNTS REQUIRING ACTION</div>
            <table>
                <thead>
                    <tr>
                        <th>Lender Name</th>
                        <th>Account Number</th>
                        <th>Account Type</th>
                        <th>Sanction Amount</th>
                        <th>EMI</th>
                        <th>Overdue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($processedData['action_steps'] as $index => $account)
                    <tr class="{{ $account['overdue_amount'] != '0' ? 'warning-row' : '' }}" style="{{ $index % 2 != 0 && $account['overdue_amount'] == '0' ? 'background: #f9fafb;' : '' }}">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? '0' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['emi'] ?? '0' }}</td>
                        <td class="{{ $account['overdue_amount'] != '0' ? 'overdue' : 'clean' }}">{{ $rupeeSymbol }} {{ $account['overdue_amount'] ?? '0' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Action Instructions Summary -->
            <div class="action-box">
                <h4>ACTION TO BE TAKEN</h4>

                <ul style="margin-left: 20px; line-height: 1.6; font-size: 10px;">
                    <li>To Contact Branch and repay total overdue including Accrued Interest thereon till date.</li>
                    <li style="margin-left: 20px;"><em>Example -</em> Overdue as per CIBIL {{ $rupeeSymbol }} 25,000 and Accrued Interest is {{ $rupeeSymbol }} 5,000. Then {{ $rupeeSymbol }} 30,000 to be paid as TOTAL Closure balance.</li>
                    <li>TOTAL Dues paid will be updated possibly in the next 15 days.</li>
                    <li>In some cases there may be delay in reporting beyond the days mentioned above. In that case a dispute regarding the same to be issued in CIBIL portal (*****link)</li>
                    <li>On payment and subsequent reporting in CIBIL the Overdue amount will show as 0 and written Off/Settled will get removed from CREDIT FACILITY STATUS.</li>
                    <li style="margin-top: 10px;"><strong>To Know the repayment amount and mode of payment</strong>
                        <ul style="list-style-type: none; margin-left: 20px; margin-top: 5px;">
                            <li>Level 1 &ndash; Contact Branch</li>
                            <li>Level 2 &ndash; Contact Regional/Zonal Office/Recovery Department</li>
                            <li>Level 3 &ndash; Contact Toll Free Number and Mail ID -</li>
                            <li>Level 4 &ndash; Contact Nodal Office number and Mail ID -</li>
                        </ul>
                    </li>
                    <li style="font-style: italic;">How to raise a dispute in CIBIL after repayment after 15 days of the month.*****link</li>
                    <li style="font-style: italic;">In case dispute is rejected then mail to nodal officer mentioning dispute ID of CIBIL and details of repayment with updated CIBIL report.</li>
                </ul>

                <div class="nb-note">
                    NB &mdash; DPD (Late payment) if reported correctly in CIBIL cannot be disputed/rectified
                </div>
            </div>
        </div>
        @endif

        <!-- Scoring Summary Section -->
        @if (isset($processedData['scoring_summary']))
        <div class="section">
            <div class="section-title">SCORING SUMMARY</div>
            <div class="score-prediction">
                <div class="prediction-item prediction-current" style="border-radius: 3px;">
                    <div class="prediction-label">Current Score</div>
                    <div class="prediction-score" style="color: #d97706;">{{ $data['cibil_score'] ?? 'N/A' }}</div>
                </div>
                <div class="prediction-item prediction-1month" style="border-radius: 3px;">
                    <div class="prediction-label">1 Month Prediction</div>
                    <div class="prediction-score" style="color: #16a34a;">{{ $processedData['scoring_summary']['score_prediction_1_month'] ?? 'N/A' }}</div>
                </div>
                <div class="prediction-item prediction-2month" style="border-radius: 3px;">
                    <div class="prediction-label">2 Month Prediction</div>
                    <div class="prediction-score" style="color: #2563eb;">{{ $processedData['scoring_summary']['score_prediction_2_months'] ?? 'N/A' }}</div>
                </div>
            </div>
            <div style="padding: 10px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 3px;">
                <strong style="color: #16a34a;">DPD Analysis:</strong> {{ $processedData['scoring_summary']['dpd_recent_12_months'] ?? 'N/A' }}
            </div>
        </div>
        @endif

        <!-- Step Up Scoring Method Section -->
        <div class="section page-break-before">
            <div class="section-title" style="border-left-color: #16a34a;">STEP UP SCORING METHOD</div>
            <div style="margin-bottom: 18px; text-align: center; padding: 10px; background: #f0fdf4; border: 1px solid #d1d5db; border-radius: 3px;">
                <span style="font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">Current CIBIL Score</span><br>
                <strong style="font-size: 18px; color: #16a34a;">{{ $data['cibil_score'] ?? 'N/A' }}</strong>
            </div>

            <div class="steps-container">
                <!-- Option A - Normal Method -->
                @if (isset($processedData['improvements']['normal_method']))
                <div class="step-column">
                    <div class="step-box normal-method">
                        <div class="step-header" style="color: #ea580c; background: #fff7ed; border: 1px solid #fed7aa;">OPTION A &mdash; NORMAL METHOD</div>
                        @foreach ($processedData['improvements']['normal_method'] as $index => $step)
                        <div class="step-item">
                            <span class="step-number step-number-normal">{{ $index + 1 }}</span>
                            <strong>{{ $step['action'] ?? 'N/A' }}</strong><br>
                            <span style="color: #6b7280; margin-left: 28px;">Expected Score: <strong style="color: #1f2937;">{{ $step['score'] ?? 'N/A' }}</strong></span><br>
                            <span style="color: #6b7280; margin-left: 28px;">Month: <strong style="color: #1f2937;">{{ $step['months'] ?? 'N/A' }}</strong></span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Option B - Faster Method -->
                @if (isset($processedData['improvements']['faster_method']))
                <div class="step-column">
                    <div class="step-box faster-method">
                        <div class="step-header" style="color: #16a34a; background: #f0fdf4; border: 1px solid #bbf7d0;">OPTION B &mdash; FASTER METHOD</div>
                        @foreach ($processedData['improvements']['faster_method'] as $index => $step)
                        <div class="step-item">
                            <span class="step-number step-number-faster">{{ $index + 1 }}</span>
                            <strong>{{ $step['action'] ?? 'N/A' }}</strong><br>
                            <span style="color: #6b7280; margin-left: 28px;">Expected Score: <strong style="color: #1f2937;">{{ $step['score'] ?? 'N/A' }}</strong></span><br>
                            <span style="color: #6b7280; margin-left: 28px;">Month: <strong style="color: #1f2937;">{{ $step['months'] ?? 'N/A' }}</strong></span>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Important Disclaimers & Notes Section -->
        <div class="notes">
            <div class="section-title" style="background: #fef3c7; border-color: #f59e0b; border-left: 4px solid #f59e0b;">IMPORTANT DISCLAIMERS & NOTES</div>

            <div class="notes-section">
                <div class="notes-section-title">Important Disclaimer</div>
                The above methods are indicative. Scores will definitely increase. The range of score mentioned may vary subject to reporting by Financial Institution/Other circumstances beyond control. Customers are hence advised there is even a possibility the result may not provide the same as indicated above.
            </div>

            <div class="notes-section">
                <div class="notes-section-title">Key Points to Remember</div>
                <ul>
                    <li>It's advisable to pay Total dues (OD + Int) and clearing Written off for further loans in future.</li>
                    <li>The updated amount is to be contacted Financial Institution to know this.</li>
                </ul>
            </div>

            <div class="notes-section">
                <div class="notes-section-title">Important Considerations</div>
                <ul>
                    <li><strong>New Loans Impact:</strong> Any New Loans availed not mentioned in the CIBIL report will vary the Projected scoring model as mentioned above.</li>
                    <li><strong>Report Updates:</strong> Kindly upload the new report once the new availed loans is/are reported in CIBIL.</li>
                    <li><strong>Loan Closures:</strong> Any loans closed and not reported then follow the instructions of reporting the same in dispute section in TU CIBIL.</li>
                </ul>
            </div>

            <div class="notes-section" style="color: #dc2626;">
                <div class="notes-section-title" style="color: #dc2626;">SUS Platform Disclaimer</div>
                <ul>
                    <li>SUS will not be held responsible for any variation not reported in CIBIL report as the simulation of score is based on the CIBIL reported.</li>
                    <li>SUS platform to be used as tool to understand and interpret how CIBIL works and CIBIL score can be improved in a fastest time possible.</li>
                    <li>There is every possibility that the method mentioned in CIBIL to improve score may not yield result in given timeframe.</li>
                    <li><strong>Independence Notice:</strong> SUS is not any way related to any bank recovery process nor with TU CIBIL.</li>
                </ul>
            </div>

            <div class="notes-section" style="color: #ea580c;">
                <div class="notes-section-title" style="color: #ea580c;">Payment Security Warning</div>
                <ul>
                    <li>Any payment to CIBIL or FI to be made directly to them ONLY.</li>
                    <li>Neither we ask nor suggest for any payment to FI or CIBIL to be made through any 3rd parties or through us.</li>
                    <li><strong>Fraud Alert:</strong> Kindly do not click on any unverified link for payment purpose. It may be any online fraud/scam.</li>
                </ul>
            </div>

            <div class="notes-section">
                <div class="notes-section-title">General Guidelines</div>
                <ul>
                    <li>Consistent on-time payments are crucial for maintaining and improving your credit score.</li>
                    <li>Monitor your credit report regularly and dispute any inaccuracies immediately.</li>
                    <li>Score improvements are projections based on current data and may vary based on actual payment behavior.</li>
                </ul>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="confidential">Confidential</div>
            <p>This report is generated based on CIBIL data as of {{ $data['report_date'] ?? 'N/A' }}</p>
            <p>For any queries, please contact your credit counselor</p>
            <p>Generated on: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
