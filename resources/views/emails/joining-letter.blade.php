<x-mail::message>
# Joining Letter

Dear **{{ $applicant->applicant_name }}**,

We are pleased to confirm your joining with **RJ HOTMAX REALTY PVT LTD**.

<x-mail::panel>
**Applicant Code:** {{ $applicant->applicant_code }}
**Position:** {{ $applicant->position }}
**Branch:** {{ $applicant->branch_name }}, {{ $applicant->city }}, {{ $applicant->state }}
**Date of Joining:** {{ \Carbon\Carbon::parse($applicant->date_of_joining)->format('d M Y') }}
**CTC:** ₹ {{ number_format($applicant->salary) }} per annum
</x-mail::panel>

Please find your official Joining Letter attached as a PDF. Kindly report on the mentioned date at 10:00 AM.

Thanks,
{{ config('app.name') }}
</x-mail::message>