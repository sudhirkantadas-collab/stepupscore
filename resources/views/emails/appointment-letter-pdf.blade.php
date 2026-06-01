<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Appointment Letter - {{ $applicant->applicant_name }}</title>
    <style>
        @page { size: A4; margin: 20mm; }
        body { font-family: 'Times New Roman', Times, serif; font-size: 13px; line-height: 1.5; color: #333; margin: 0; padding: 0; }
        .page-break { page-break-after: always; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .company-details { text-align: right; font-size: 11px; line-height: 1.3; }
        .company-name-header { font-size: 16px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
        .document-title { text-align: center; text-decoration: underline; font-weight: bold; font-size: 16px; margin: 40px 0; text-transform: uppercase; }
        .content { text-align: justify; }
        .terms-list { margin-top: 20px; padding-left: 20px; }
        .terms-list li { margin-bottom: 10px; text-align: justify; }
        .footer-section { margin-top: 40px; }
        .acceptance-section { margin-top: 60px; border-top: 1px solid #ccc; padding-top: 20px; }
        .acceptance-title { color: #2c3e50; font-weight: bold; font-size: 14px; margin-bottom: 15px; }
        .sig-line { display: inline-block; width: 200px; border-bottom: 1px solid #000; margin-left: 10px; }
        .annexure-title { text-align: center; font-weight: bold; font-size: 16px; margin: 30px 0; }
        .salary-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .salary-table th, .salary-table td { border: 1px solid #000; padding: 8px; text-align: left; }
        .salary-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; }
        .text-right { text-align: right !important; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>

    <!-- PAGE 1: APPOINTMENT LETTER -->
    <div class="page-break">
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    {{-- <div style="font-size: 20px; font-weight: bold; color: #000080;">RJ</div> --}}
                    <div style="font-weight: bold; font-size: 12px; margin-top: 5px;">{{ config('app.name') }}</div>
                </td>
                <td class="company-details" style="vertical-align: middle;">
                    <div class="company-name-header">STEPUP SCORE</div>
                    {{-- CIN-U452020R2016PTC020075<br> --}}
                    <br>
                    PHONE NO-9861692730<br>
                    WEBSITE-WWW.STEPUPSCORE.COM<br>
                    EMAIL ID-info@stepupscore.com
                </td>
            </tr>
        </table>

        <div class="document-title">Letter of Appointment</div>

        <div class="content">
            <p>Dear Mr./Ms. {{ $applicant->applicant_name }},</p>

            <p>
                As per the directives of management and exigency of services, we are pleased to appoint you as
                <strong>{{ ucwords(str_replace('_', ' ', $applicant->position)) }}</strong>
                in our Organization. You will be based at our office in
                <strong>{{ $applicant->city }}</strong>, with effect from
                <strong>{{ $applicant->date_of_joining ? \Carbon\Carbon::parse($applicant->date_of_joining)->format('d/m/Y') : '[Date]' }}</strong>
                on the following terms and conditions.
            </p>

            <ol class="terms-list">
                <li>You shall be paid a consolidated remuneration of
                    <strong>INR {{ number_format($applicant->salary, 2) }}/-</strong>
                    per month as take-home as discussed and mutually agreed at the time of interview.
                </li>
                <li>You shall be on probation for a period of Six months from the date of joining. Your probation can be extended if your performance is not found satisfactory. You will remain on probation unless confirmed in writing.</li>
                <li>After successful completion of probation, if your performance is satisfactory, you will be confirmed on your post in writing.</li>
                <li>You will report to the <strong>Managing Director</strong>.</li>
                <li>Your annual increments will be applicable after completion of 12 months of employment.</li>
                <li>Working days: Monday to Saturday. Working hours: 10:00 AM to 07:00 PM.</li>
                <li>You shall diligently carry out all instructions to the best of your knowledge, skill and ability.</li>
                <li>Continuation of service is subject to company requirements. Management may transfer you to another location based on operational needs.</li>
                <li>You will automatically retire on reaching the age of 60 years or earlier if found unfit.</li>
                <li>Either party may terminate employment by providing 30 days' written notice or salary in lieu thereof.</li>
                <li>You are expected to adhere to the company's rules, policies, and code of conduct.</li>
                <li>You shall maintain confidentiality of all company-related information during and after employment.</li>
                <li>Any violation of company policies may lead to disciplinary action, including termination.</li>
            </ol>

            <p style="margin-top: 20px;">
                Please return the duplicate copy of this appointment letter duly signed as acceptance of the above terms.
                We congratulate you and wish you a long and rewarding career with us.
            </p>
        </div>

        <div class="footer-section">
            <p>With best wishes,</p>
            <p>For <strong>STEPUP SCORE</strong></p>
            <br><br>
            __________________________<br>
            {{-- <strong>Subrat Ranjan Jena</strong> --}}
            <br>
            Managing Director
        </div>

        <div class="acceptance-section">
            <div class="acceptance-title">Acceptance of Appointment</div>
            <p>I, {{ $applicant->applicant_name }}, hereby accept the terms and conditions of this appointment letter.</p>
            <br>
            <p>Signature: <span class="sig-line"></span> &nbsp;&nbsp; Date: <span class="sig-line" style="width:120px;"></span></p>
        </div>
    </div>

    <!-- PAGE 2: ANNEXURE 1 (SALARY BREAKUP) -->
    <div>
        <table class="header-table">
            <tr>
                <td style="width: 50%; vertical-align: middle;">
                    {{-- <div style="font-size: 20px; font-weight: bold; color: #000080;">RJ</div> --}}
                    <div style="font-weight: bold; font-size: 12px; margin-top: 5px;">{{ config('app.name') }}</div>
                </td>
                <td class="company-details" style="vertical-align: middle;">
                    <div class="company-name-header">STEPUP SCORE</div>
                    {{-- CIN-U452020R2016PTC020075 --}}
                    <br>
                    PHONE NO-9861692730<br>
                    WEBSITE-WWW.STEPUPSCORE.COM<br>
                    EMAIL ID-info@stepupscore.com
                </td>
            </tr>
        </table>

        <div class="annexure-title">Annexure 1 — Salary Breakup</div>

        <div style="margin-bottom: 20px; line-height: 1.8;">
            <strong>NAME:</strong> {{ $applicant->applicant_name }}<br>
            <strong>DESIGNATION:</strong> {{ ucwords(str_replace('_', ' ', $applicant->position)) }}<br>
            <strong>DATE OF JOINING:</strong> {{ $applicant->date_of_joining ? \Carbon\Carbon::parse($applicant->date_of_joining)->format('d/m/Y') : '[Date]' }}
        </div>

        @php
            $salary    = (float) $applicant->salary;
            $basic     = $salary * 0.40;
            $hra       = $salary * 0.20;
            $convey    = $salary * 0.08;
            $medical   = $salary * 0.20;
            $other     = $salary * 0.12;
            $gross     = $salary;
            $pf        = $basic * 0.12;
            $esic      = $salary * 0.0075;
            $inhand    = $gross - $pf - $esic;
        @endphp

        <table class="salary-table">
            <thead>
                <tr>
                    <th>Particulars</th>
                    <th>Monthly Amount (INR)</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Basic (40%)</td><td class="text-right">{{ number_format($basic, 0) }}</td></tr>
                <tr><td>HRA (20%)</td><td class="text-right">{{ number_format($hra, 0) }}</td></tr>
                <tr><td>Conveyance (8%)</td><td class="text-right">{{ number_format($convey, 0) }}</td></tr>
                <tr><td>Medical Allowance (20%)</td><td class="text-right">{{ number_format($medical, 0) }}</td></tr>
                <tr><td>Other Allowance (12%)</td><td class="text-right">{{ number_format($other, 0) }}</td></tr>
                <tr class="font-bold"><td>Gross Salary</td><td class="text-right">{{ number_format($gross, 0) }}</td></tr>
                <tr><td>Add: ESIC</td><td class="text-right">0</td></tr>
                <tr><td>Add: PF</td><td class="text-right">0</td></tr>
                <tr><td>Add: Accidental Insurance</td><td class="text-right">0</td></tr>
                <tr><td>Add: Mediclaim</td><td class="text-right">0</td></tr>
                <tr class="font-bold"><td>CTC per Month</td><td class="text-right">{{ number_format($gross, 0) }}</td></tr>
                <tr><td>Less: ESIC (0.75% of Gross)</td><td class="text-right">{{ number_format($esic, 0) }}</td></tr>
                <tr><td>Less: TDS</td><td class="text-right">0</td></tr>
                <tr><td>Less: PF (12% of Basic)</td><td class="text-right">{{ number_format($pf, 0) }}</td></tr>
                <tr><td>Less: Bonus</td><td class="text-right">0</td></tr>
                <tr><td>Less: PT</td><td class="text-right">0</td></tr>
                <tr class="font-bold" style="background-color: #f9f9f9;">
                    <td>In Hand Salary Per Month</td>
                    <td class="text-right">{{ number_format($inhand, 0) }}/-</td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>