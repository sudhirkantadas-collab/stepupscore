<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Offer Letter - {{ $applicant->applicant_name }}</title>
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
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 50px; }
        .logo-cell { width: 30%; vertical-align: middle; }
        .company-info-cell { width: 70%; font-size: 13px; line-height: 1.3; vertical-align: middle; }
        .company-name { font-size: 22px; font-weight: bold; color: #000080; margin-bottom: 5px; text-transform: uppercase; }
        .company-details { font-size: 11px; font-weight: bold; }
        .document-title { text-align: center; font-weight: bold; text-decoration: underline; font-size: 18px; margin-bottom: 40px; text-transform: uppercase; }
        .meta-data { margin-bottom: 20px; }
        .salutation { margin-bottom: 20px; }
        .content { text-align: justify; margin-bottom: 20px; }
        .highlight { font-weight: bold; }
        .signature-container { margin-top: 50px; }
        .sig-table { width: 100%; border-collapse: collapse; }
        .sig-box { width: 50%; vertical-align: top; }
        .sig-box-right { text-align: right; }
        .sig-line { margin-top: 60px; font-weight: bold; font-size: 12px; }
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
                {{-- Logo removed (GD extension not available) --}}
                {{-- <div style="font-size: 20px; font-weight: bold; color: #000080;">RJ</div> --}}
            </td>
            <td class="company-info-cell">
                <div class="company-name">STEPUP SCORE</div>
                <div class="company-details">
                    {{-- CIN-U452020R2016PTC020075<br> --}}
                    PHONE NO- 9861692730<br>
                    EMAIL ID-info@stepupscore.com
                </div>
            </td>
        </tr>
    </table>

    <!-- Title -->
    <div class="document-title">OFFER LETTER</div>

    <!-- Date -->
    <div class="meta-data">
        Offer Date: {{ now()->format('d/m/Y') }}
    </div>

    <!-- Salutation -->
    <div class="salutation">
        Dear {{ $applicant->applicant_name }},
    </div>

    <!-- Content -->
    <div class="content">
        <p>
            Congratulations! We are pleased to confirm that you have been selected to work for
            <span class="highlight">STEPUP SCORE</span>. We are delighted to make you the following job offer.
            The position we are offering you is that of
            <span class="highlight">{{ ucwords(str_replace('_', ' ', $applicant->position)) }}</span>
            with a monthly cost to company
            <span class="highlight">INR {{ number_format($applicant->salary, 2) }}/-</span>.
        </p>

        <p>
            We would like you to start on
            <span class="highlight">
                {{ $applicant->date_of_joining
                    ? \Carbon\Carbon::parse($applicant->date_of_joining)->format('d/m/Y')
                    : '[Date]' }}
            </span>,
            reporting at 10:00 AM. Please report to the Managing Director for documentation and orientation.
            Please sign the enclosed copy of this letter and return it by the joining date to indicate your acceptance.
        </p>

        <p>
            We are confident you will make a significant contribution to the success of
            STEPUP SCORE and look forward to working with you.
        </p>
    </div>

    <!-- Signature -->
    <div class="signature-container">
        <p>Sincerely,</p>
        <p>STEPUP SCORE</p>
        <table class="sig-table">
            <tr>
                <td class="sig-box">
                    <div class="sig-line">
                        __________________________<br>
                      <br>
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

    <!-- Footer -->
    <div class="footer-bar">
  A-56, 2nd Floor, Near HHI Building,
Sriya Talkies Road, Kharavelanagar,
Bhubaneswar – 751001, Odisha
    </div>

</body>
</html>