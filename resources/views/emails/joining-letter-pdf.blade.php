<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Joining Letter - {{ $applicant->applicant_name }}</title>
    <style>
        @page { size: A4; margin: 0; }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            color: #000;
            line-height: 1.6;
            margin: 0;
            padding: 20mm;
            padding-bottom: 40mm;
        }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .logo-cell { width: 30%; vertical-align: middle; }
        .company-info-cell { width: 70%; font-size: 13px; line-height: 1.3; vertical-align: middle; }
        .company-name { font-size: 22px; font-weight: bold; color: #000080; margin-bottom: 5px; text-transform: uppercase; }
        .company-details { font-size: 11px; font-weight: bold; }
        .blue-line { border-top: 3px solid #3498db; margin-bottom: 25px; }
        .document-title { text-align: center; font-weight: bold; text-decoration: underline; font-size: 18px; margin-bottom: 30px; text-transform: uppercase; }
        .meta-data { margin-bottom: 20px; font-size: 13px; }
        .address-section { margin-bottom: 30px; }
        .content { text-align: justify; margin-bottom: 20px; }
        .highlight { font-weight: bold; }
        .terms-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .terms-table td { padding: 6px 10px; vertical-align: top; }
        .terms-table td:first-child { font-weight: bold; width: 200px; white-space: nowrap; }
        .signature-container { margin-top: 40px; }
        .sig-table { width: 100%; border-collapse: collapse; }
        .sig-box { width: 50%; vertical-align: top; }
        .sig-box-right { text-align: right; }
        .sig-line { margin-top: 50px; font-weight: bold; font-size: 12px; }
        .acceptance-block { margin-top: 40px; border-top: 1px solid #ccc; padding-top: 15px; }
        .acceptance-title { font-weight: bold; text-transform: uppercase; margin-bottom: 10px; font-size: 13px; }
        .footer-bar {
            position: fixed;
            bottom: 0; left: 0;
            width: 100%;
            background-color: #ffcc00;
            color: #000;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
            padding: 10px 0;
            border-top: 2px solid #000;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                {{-- <div style="font-size: 20px; font-weight: bold; color: #000080;">RJ</div> --}}
            </td>
            <td class="company-info-cell">
                <div class="company-name">STEPUP SCORE</div>
                <div class="company-details">
                    {{-- CIN-U452020R2016PTC020075 --}}
                    {{-- <br> --}}
                   PHONE NO- 9861692730<br>
                    EMAIL ID-info@stepupscore.com
                </div>
            </td>
        </tr>
    </table>

    <div class="blue-line"></div>

    <!-- Title -->
    <div class="document-title">JOINING LETTER</div>

    <!-- Meta -->
    <div class="meta-data">
        Date: {{ now()->format('d/m/Y') }}<br>
        Ref No: SS/JOIN/{{ date('Y') }}/{{ str_pad($applicant->id, 4, '0', STR_PAD_LEFT) }}
    </div>

    <!-- Recipient -->
    <div class="address-section">
        To,<br>
        <strong>{{ $applicant->applicant_name }}</strong><br>
        {{ $applicant->address ?? '' }}<br>
        {{ $applicant->city }}, {{ $applicant->state }}
    </div>

    <!-- Content -->
    <div class="content">
        <p>Dear <span class="highlight">{{ $applicant->applicant_name }}</span>,</p>

        <p>
            With reference to your acceptance of our Offer Letter, we are pleased to confirm your appointment
            as <span class="highlight">{{ ucwords(str_replace('_', ' ', $applicant->position)) }}</span>
            at <span class="highlight">STEPUP SCORE</span>.
        </p>

        <p>Your terms of joining are as follows:</p>
    </div>

    <!-- Terms Table -->
    <table class="terms-table">
        <tr>
            <td>Date of Joining</td>
            <td>:&nbsp;
                {{ $applicant->date_of_joining
                    ? \Carbon\Carbon::parse($applicant->date_of_joining)->format('d/m/Y')
                    : '[Date]' }}
            </td>
        </tr>
        <tr>
            <td>Designation</td>
            <td>:&nbsp; {{ ucwords(str_replace('_', ' ', $applicant->position)) }}</td>
        </tr>
        <tr>
            <td>Department</td>
           <td>:&nbsp; {{ ucwords(str_replace('_', ' ', is_string($applicant->department) ? $applicant->department : $applicant->department->value)) }}</td>
        </tr>
        <tr>
            <td>Branch / Location</td>
            <td>:&nbsp; {{ $applicant->branch_name }}, {{ $applicant->city }}, {{ $applicant->state }}</td>
        </tr>
        <tr>
            <td>CTC (Per Annum)</td>
            <td>:&nbsp; INR {{ number_format($applicant->salary, 2) }}/-</td>
        </tr>
        <tr>
            <td>Reporting Time</td>
            <td>:&nbsp; 10:00 AM</td>
        </tr>
        <tr>
            <td>Probation Period</td>
            <td>:&nbsp; 6 Months</td>
        </tr>
        <tr>
            <td>Notice Period</td>
            <td>:&nbsp; 15 days (probation) / 30 days (post confirmation)</td>
        </tr>
    </table>

    <div class="content">
        <p>
            Please report to the HR Department on your joining date with the following documents:
            educational certificates, identity proof, address proof, PAN card, Aadhaar card,
            and passport-size photographs.
        </p>
        <p>We welcome you to the STEPUP SCORE family and wish you a rewarding career ahead.</p>
    </div>

    <!-- Signature -->
    <div class="signature-container">
        <p>Yours Sincerely,</p>
        <p>For <strong>STEPUP SCORE</strong></p>
        <table class="sig-table">
            <tr>
                <td class="sig-box">
                    <div class="sig-line">
                        __________________________<br>
                        {{-- SUBRAT RANJAN JENA<br> --}}
                        AUTHORISED SIGNATORY
                    </div>
                </td>
                <td class="sig-box sig-box-right">
                    <div class="sig-line">
                        __________________________<br>
                        SIGNATURE OF THE EMPLOYEE
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Acceptance -->
    <div class="acceptance-block">
        <div class="acceptance-title">ACCEPTANCE</div>
        <p>I accept the above joining terms and will report on _______________.</p>
        <br>
        <p>Signature: _________________________ &nbsp;&nbsp; Date: _____________</p>
    </div>

    <!-- Footer -->
    <div class="footer-bar">
       A-56, 2nd Floor, Near HHI Building,
Sriya Talkies Road, Kharavelanagar,
Bhubaneswar – 751001, Odisha
    </div>

</body>
</html>