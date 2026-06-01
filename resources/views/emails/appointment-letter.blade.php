<x-mail::message>
# Appointment Letter

Dear **{{ $applicant->applicant_name }}**,

We are pleased to appoint you at **RJ HOTMAX REALTY PVT LTD**.

<x-mail::panel>
**Applicant Code:** {{ $applicant->applicant_code }}
**Position:** {{ ucwords(str_replace('_', ' ', $applicant->position)) }}
**Branch:** {{ $applicant->branch_name }}, {{ $applicant->city }}, {{ $applicant->state }}
**Date of Joining:** {{ \Carbon\Carbon::parse($applicant->date_of_joining)->format('d M Y') }}
**CTC (Per Month):** ₹ {{ number_format($applicant->salary) }}
</x-mail::panel>

Please find your official Appointment Letter with Salary Annexure attached as a PDF.

Kindly sign and return the duplicate copy as acceptance of the terms mentioned.

Thanks,
{{ config('app.name') }}
</x-mail::message>