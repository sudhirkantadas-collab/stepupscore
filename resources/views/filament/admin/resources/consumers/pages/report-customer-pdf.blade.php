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
            font-size: 12px;
            line-height: 1.4;
            color: #333;
            background: white;
        }

        .container {
            max-width: 100%;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            color: #1e40af;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .score-box {
            background: #f3f4f6;
            border: 2px solid #1e40af;
            padding: 15px;
            margin: 15px auto;
            width: 300px;
            text-align: center;
        }

        .score-number {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
        }

        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }

        .section-title {
            background: #e5e7eb;
            padding: 8px 12px;
            font-weight: bold;
            font-size: 14px;
            border: 1px solid #333;
            margin-bottom: 10px;
        }

        .grid-2 {
            display: table;
            width: 100%;
        }

        .grid-2 .col {
            display: table-cell;
            width: 50%;
            padding: 5px;
            vertical-align: top;
        }

        .grid-3 {
            display: table;
            width: 100%;
        }

        .grid-3 .col {
            display: table-cell;
            width: 33.33%;
            padding: 8px;
            text-align: center;
            border: 1px solid #ccc;
            background: #f9fafb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }

        th, td {
            border: 1px solid #333;
            padding: 6px 4px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
        }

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

        .steps-container {
            display: table;
            width: 100%;
        }

        .step-column {
            display: table-cell;
            width: 50%;
            padding: 0 10px;
            vertical-align: top;
        }

        .step-box {
            border: 1px solid #333;
            padding: 10px;
            margin-bottom: 10px;
        }

        .step-header {
            font-weight: bold;
            text-align: center;
            padding: 8px;
            margin-bottom: 10px;
        }

        .normal-method {
            background: #fff7ed;
            border-color: #ea580c;
        }

        .faster-method {
            background: #f0fdf4;
            border-color: #059669;
        }

        .step-item {
            margin-bottom: 10px;
            padding: 8px;
            background: #f9fafb;
            border-left: 4px solid #6b7280;
        }

        .score-prediction {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }

        .prediction-item {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 10px;
            border: 1px solid #333;
        }

        .prediction-score {
            font-size: 20px;
            font-weight: bold;
            color: #1e40af;
        }

        .notes {
            background: #fffbeb;
            border: 1px solid #f59e0b;
            padding: 15px;
            margin-top: 20px;
        }

        .notes ul {
            margin-left: 20px;
        }

        .notes li {
            margin-bottom: 8px;
        }

        .footer {
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 15px;
            margin-top: 30px;
            font-size: 10px;
            color: #666;
        }

        @page {
            margin: 1cm;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header Section -->
        <div class="header">
            <h1>CIBIL CREDIT REPORT ANALYSIS & PERSONAL DETAILS</h1>
            <p>Comprehensive Credit Profile Review - Report Date: {{ $data['report_date'] ?? 'N/A' }}</p>
        </div>

        <!-- Combined Personal Details & Score Section -->
        <div class="section">
            <div class="section-title">PERSONAL INFORMATION & CIBIL SCORE</div>
            <div class="grid-2">
                <div class="col">
                    <strong>Full Name:</strong> {{ $data['name'] ?? 'N/A' }}<br>
                    <strong>Date of Birth:</strong> {{ $data['dob'] ?? 'N/A' }}<br>
                    <strong>Gender:</strong> {{ $data['gender'] ?? 'N/A' }}<br>
                    <strong>PAN Number:</strong> {{ $data['pan'] ?? 'N/A' }}<br>
                    <strong>Mobile Phone:</strong> {{ $data['mobile_phone'] ?? 'N/A' }}<br>
                    <strong>Email Address:</strong> {{ $data['email'] ?? 'N/A' }}<br>
                    <strong>Complete Address:</strong> {{ $data['address'] ?? 'N/A' }}
                </div>
                <div class="col">
                    <div class="score-box" style="margin: 0; width: 100%;">
                        <div class="score-number">CIBIL Score: {{ $data['cibil_score'] ?? 'N/A' }}</div>
                        <div>out of 900 | Grade: {{ $scoreGrade }}</div>
                    </div>
                    <div style="margin-top: 15px; border: 1px solid #ccc; padding: 10px;">
                        <strong>Score Ranges:</strong><br>
                        @php
                            $userScore = $data['cibil_score'] ?? 300;
                            $ranges = [
                                ['min' => 300, 'max' => 649, 'label' => 'Poor'],
                                ['min' => 650, 'max' => 699, 'label' => 'Fair'],
                                ['min' => 700, 'max' => 749, 'label' => 'Good'],
                                ['min' => 750, 'max' => 900, 'label' => 'Excellent']
                            ];
                        @endphp
                        @foreach($ranges as $range)
                            @php $isUserRange = $userScore >= $range['min'] && $userScore <= $range['max']; @endphp
                            <span style="{{ $isUserRange ? 'font-weight: bold; color: #1e40af;' : '' }}">
                                {{ $range['label'] }}: {{ $range['min'] }}-{{ $range['max'] }}
                                @if($isUserRange) - Your Score @endif
                            </span><br>
                        @endforeach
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
                    <td style="text-align: center; background: #f0fdf4;"><strong>Active Accounts</strong><br>{{ $processedData['report_summary']['active_accounts'] ?? 0 }}</td>
                    <td style="text-align: center; background: #eff6ff;"><strong>Closed Accounts</strong><br>{{ $processedData['report_summary']['closed_accounts'] ?? 0 }}</td>
                    <td style="text-align: center; background: #f9fafb;"><strong>Total Accounts</strong><br>{{ $processedData['report_summary']['total_accounts'] ?? 0 }}</td>
                    <td style="text-align: center; background: #fdf2f8;"><strong>Total Outstanding</strong><br>{{ $rupeeSymbol }} {{ $processedData['report_summary']['total_loan_outstanding'] ?? '0' }}</td>
                </tr>
            </table>

            <!-- Financial Breakdown -->
            <div class="grid-3">
                <div class="col">
                    <strong>Loan Distribution</strong><br>
                    Secured Amount: {{ $rupeeSymbol }} {{ $processedData['report_summary']['secured_amount'] ?? '0' }}<br>
                    Unsecured Amount: {{ $rupeeSymbol }} {{ $processedData['report_summary']['unsecured_amount'] ?? '0' }}<br>
                    Personal/Business: {{ $rupeeSymbol }} {{ $processedData['report_summary']['personal_business_loan'] ?? '0' }}
                </div>
                <div class="col">
                    <strong>Credit Products</strong><br>
                    Housing/LAP: {{ $rupeeSymbol }} {{ $processedData['report_summary']['housing_lap_loan'] ?? '0' }}<br>
                    Credit Card: {{ $rupeeSymbol }} {{ $processedData['report_summary']['credit_card'] ?? '0' }}<br>
                    Consumer Loan: {{ $rupeeSymbol }} {{ $processedData['report_summary']['consumer_loan'] ?? '0' }}
                </div>
                <div class="col">
                    @if(($processedData['report_summary']['wo_sett_suit_count'] ?? '0') != '0')
                        <strong style="color: #dc2626;">Write-off/Settlement</strong><br>
                        {{ $processedData['report_summary']['wo_sett_suit_count'] ?? '0' }} accounts affected<br>
                        Amount: {{ $rupeeSymbol }} {{ $processedData['report_summary']['wo_sett_suit_amount'] ?? '0' }}
                    @else
                        <strong style="color: #059669;">No Defaults</strong><br>
                        Clean Credit History<br>
                        All accounts in good standing
                    @endif
                </div>
            </div>
        </div>

        <!-- Active Accounts Section -->
        @if(!empty($processedData['active_accounts_list']))
        <div class="section">
            <div class="section-title">ACTIVE ACCOUNTS - DETAILED INFORMATION ({{ count($processedData['active_accounts_list']) }} Account{{ count($processedData['active_accounts_list']) > 1 ? 's' : '' }})</div>
            <table>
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
                    @foreach($processedData['active_accounts_list'] as $account)
                        @php
                            $paymentHistory = $parsePaymentHistory($account['payment_history_24_months'] ?? '');
                            $dpdCount = collect($paymentHistory)->where('status', '!=', 'STD')->count();
                            $stdCount = collect($paymentHistory)->where('status', 'STD')->count();
                        @endphp
                    <tr>
                        <td>{{ $account['lender_name'] ?? 'N/A' }}<br><small>{{ $account['account_number'] ?? 'N/A' }}</small></td>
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
                        <td style="font-size: 9px;">
                            @if(!empty($paymentHistory))
                                Standard: {{ $stdCount }}<br>
                                DPD: {{ $dpdCount }}<br>
                                <small>{{ Str::limit($account['payment_history_24_months'], 30) }}</small>
                            @else
                                No Payment History Available
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Closed Accounts Section -->
        @if(isset($processedData['closed_accounts_list']) && is_array($processedData['closed_accounts_list']) && count($processedData['closed_accounts_list']) > 0)
        <div class="section">
            <div class="section-title">CLOSED ACCOUNTS (Top 3)</div>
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
                    @foreach($processedData['closed_accounts_list'] as $account)
                    <tr>
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td>{{ $account['ownership'] ?? 'N/A' }}</td>
                        <td>{{ $account['loan_acc_open_date'] ?? 'N/A' }}</td>
                        <td>{{ $account['loan_closed_date'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? '0' }}</td>
                        <td>{{ $account['dpd_last_6_months'] ?? 'N/A' }}</td>
                        <td>{{ $account['dpd_last_12_months'] ?? 'N/A' }}</td>
                        <td>{{ $account['dpd_last_24_months'] ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Negative Accounts Section -->
        @if(isset($processedData['negative_accounts_list']) && is_array($processedData['negative_accounts_list']) && count($processedData['negative_accounts_list']) > 0)
        <div class="section">
            <div class="section-title">NEGATIVE ACCOUNTS ({{ count($processedData['negative_accounts_list']) }} Account{{ count($processedData['negative_accounts_list']) > 1 ? 's' : '' }})</div>
            <table>
                <thead>
                    <tr>
                        <th>Lender Name</th>
                        <th>Account No.</th>
                        <th>Account Type</th>
                        <th>Status</th>
                        <th>Sanctioned Amount</th>
                        <th>Outstanding Balance</th>
                        <th>Open Date</th>
                        <th>Close Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($processedData['negative_accounts_list'] as $account)
                    <tr class="warning-row">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td class="overdue">{{ $account['account_status'] ?? 'N/A' }}</td>
                        <td>₹ {{ $account['sanction_amount'] ?? 0 }}</td>
                        <td>₹ {{ $account['current_balance'] ?? 0 }}</td>
                        <td>{{ $account['open_date'] ?? 'N/A' }}</td>
                        <td>{{ $account['close_date'] ?? 'N/A' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        <!-- Action Required Accounts Section -->
        @if(isset($processedData['action_steps']) && is_array($processedData['action_steps']))
        <div class="section page-break">
            <div class="section-title">ACCOUNTS REQUIRING ACTION</div>
            <table>
                <thead>
                    <tr>
                        <th>Lender Name</th>
                        <th>Account Number</th>
                        <th>Account Type</th>
                        <th>Sanction Amount</th>
                        <th>EMI</th>
                        <th>Overdue</th>
                        <th>Action Required</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($processedData['action_steps'] as $account)
                    <tr class="{{ $account['overdue_amount'] != '0' ? 'warning-row' : '' }}">
                        <td>{{ $account['lender_name'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_number'] ?? 'N/A' }}</td>
                        <td>{{ $account['account_type'] ?? 'N/A' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['sanction_amount'] ?? '0' }}</td>
                        <td>{{ $rupeeSymbol }} {{ $account['emi'] ?? '0' }}</td>
                        <td class="{{ $account['overdue_amount'] != '0' ? 'overdue' : 'clean' }}">{{ $rupeeSymbol }} {{ $account['overdue_amount'] ?? '0' }}</td>
                        <td>
                            @if(isset($account['action_items']) && is_array($account['action_items']))
                                @foreach($account['action_items'] as $action)
                                    • {{ $action }}<br>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Action Instructions Summary -->
            <div style="margin-top: 20px; padding: 15px; border: 1px solid #333; background: #f9fafb;">
                <h4 style="margin-bottom: 10px; text-decoration: underline;">ACTION TO BE TAKEN</h4>

                <div style="margin-bottom: 15px;">
                    <strong>Payment Instructions:</strong><br>
                    • Contact Branch and repay total overdue including Amount due for the current month.<br>
                    • Example: Overdue till March {{ $rupeeSymbol }} 25,000 and April EMI is {{ $rupeeSymbol }} 5,000. Then {{ $rupeeSymbol }} 30,000 to be paid in APRIL MONTH.
                </div>

                <div style="margin-bottom: 15px;">
                    <strong>CIBIL Reporting Timeline:</strong><br>
                    • Dues paid on or before 15th: Will be updated possibly in the next 7-10 days of the same month.<br>
                    • Dues paid on or before 30th/31st: Will be updated possibly in the next 7-10 days of the next month.<br>
                    • Post Payment: On payment and subsequent reporting in CIBIL the Overdue amount will show as 0.
                </div>

                <div style="margin-bottom: 15px;">
                    <strong>Contact Hierarchy for Repayment Information:</strong><br>
                    Level 1: Contact Branch | Level 2: Contact Regional/Zonal Office/Recovery Department<br>
                    Level 3: Contact Toll Free Number and Mail ID | Level 4: Contact Nodal Office number and Mail ID
                </div>

                <div style="color: #dc2626; font-weight: bold;">
                    <strong>Important Note:</strong> DPD (Late payment) if reported correctly in CIBIL cannot be disputed/rectified.
                </div>
            </div>
        </div>
        @endif

        <!-- Scoring Summary Section -->
        @if(isset($processedData['scoring_summary']))
        <div class="section">
            <div class="section-title">SCORING SUMMARY</div>
            <div class="score-prediction">
                <div class="prediction-item">
                    <strong>Current Score</strong><br>
                    <div class="prediction-score">{{ $data['cibil_score'] ?? 'N/A' }}</div>
                </div>
                <div class="prediction-item">
                    <strong>1 Month Prediction</strong><br>
                    <div class="prediction-score" style="color: #059669;">{{ $processedData['scoring_summary']['score_prediction_1_month'] ?? 'N/A' }}</div>
                </div>
                <div class="prediction-item">
                    <strong>2 Month Prediction</strong><br>
                    <div class="prediction-score" style="color: #1e40af;">{{ $processedData['scoring_summary']['score_prediction_2_months'] ?? 'N/A' }}</div>
                </div>
            </div>
            <div style="padding: 10px; background: #f9fafb; border: 1px solid #ccc;">
                <strong>DPD Analysis:</strong> {{ $processedData['scoring_summary']['dpd_recent_12_months'] ?? 'N/A' }}
            </div>
        </div>
        @endif

        <!-- Step Up Scoring Method Section -->
        <div class="section">
            <div class="section-title">STEP UP SCORING METHOD</div>
            <div style="margin-bottom: 20px; text-align: center;">
                <strong style="font-size: 16px; color: #1e40af;">Current CIBIL Score: {{ $data['cibil_score'] ?? 'N/A' }}</strong>
            </div>

            <div class="steps-container">
                <!-- Option A - Normal Method -->
                @if(isset($processedData['improvements']['normal_method']))
                <div class="step-column">
                    <div class="step-box normal-method">
                        <div class="step-header" style="color: #ea580c;">OPTION A - NORMAL METHOD</div>
                        @foreach($processedData['improvements']['normal_method'] as $index => $step)
                        <div class="step-item">
                            <strong>Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</strong><br>
                            Expected Score: {{ $step['score'] ?? 'N/A' }}<br>
                            Month: {{ $step['months'] ?? 'N/A' }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Option B - Faster Method -->
                @if(isset($processedData['improvements']['faster_method']))
                <div class="step-column">
                    <div class="step-box faster-method">
                        <div class="step-header" style="color: #059669;">OPTION B - FASTER METHOD</div>
                        @foreach($processedData['improvements']['faster_method'] as $index => $step)
                        <div class="step-item">
                            <strong>Step {{ $index + 1 }}: {{ $step['action'] ?? 'N/A' }}</strong><br>
                            Expected Score: {{ $step['score'] ?? 'N/A' }}<br>
                            Month: {{ $step['months'] ?? 'N/A' }}
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Important Disclaimers & Notes Section -->
        <div class="notes">
            <div class="section-title" style="background: #fef3c7; border-color: #f59e0b;">IMPORTANT DISCLAIMERS & NOTES</div>

            <div style="margin-bottom: 15px;">
                <strong>Important Disclaimer:</strong><br>
                The above methods are indicative. Scores will definitely increase. The range of score mentioned may vary subject to reporting by Financial Institution/Other circumstances beyond control. Customers are hence advised there is even a possibility the result may not provide the same as indicated above.
            </div>

            <div style="margin-bottom: 15px;">
                <strong>Key Points to Remember:</strong><br>
                • It's advisable to pay Total dues (OD + Int) and clearing Written off for further loans in future.<br>
                • The updated amount is to be contacted Financial Institution to know this.
            </div>

            <div style="margin-bottom: 15px;">
                <strong>Important Considerations:</strong><br>
                • New Loans Impact: Any New Loans availed not mentioned in the CIBIL report will vary the Projected scoring model as mentioned above.<br>
                • Report Updates: Kindly upload the new report once the new availed loans is/are reported in CIBIL.<br>
                • Loan Closures: Any loans closed and not reported then follow the instructions of reporting the same in dispute section in TU CIBIL.
            </div>

            <div style="margin-bottom: 15px; color: #dc2626;">
                <strong>SUS Platform Disclaimer:</strong><br>
                • SUS will not be held responsible for any variation not reported in CIBIL report as the simulation of score is based on the CIBIL reported.<br>
                • SUS platform to be used as tool to understand and interpret how CIBIL works and CIBIL score can be improved in a fastest time possible.<br>
                • There is every possibility that the method mentioned in CIBIL to improve score may not yield result in given timeframe.<br>
                • Independence Notice: SUS is not any way related to any bank recovery process nor with TU CIBIL.
            </div>

            <div style="margin-bottom: 15px; color: #ea580c;">
                <strong>⚠️ Payment Security Warning:</strong><br>
                • Any payment to CIBIL or FI to be made directly to them ONLY.<br>
                • Neither we ask nor suggest for any payment to FI or CIBIL to be made through any 3rd parties or through us.<br>
                • Fraud Alert: Kindly do not click on any unverified link for payment purpose. It may be any online fraud/scam.
            </div>

            <div>
                <strong>General Guidelines:</strong><br>
                • Consistent on-time payments are crucial for maintaining and improving your credit score.<br>
                • Monitor your credit report regularly and dispute any inaccuracies immediately.<br>
                • Score improvements are projections based on current data and may vary based on actual payment behavior.
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>This report is generated based on CIBIL data as of {{ $data['report_date'] ?? 'N/A' }}</p>
            <p>For any queries, please contact your credit counselor</p>
            <p>Generated on: {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
