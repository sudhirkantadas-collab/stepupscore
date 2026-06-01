<x-mail::message>
# Offer Letter

Dear **{{ $applicant->applicant_name }}**,

{{-- We are pleased to offer you the position of **{{ $applicant->position }}** in our **{{ $applicant->department->getLabel() }}** department. --}}

<x-mail::panel>
**Applicant Code:** {{ $applicant->applicant_code }}
**Position:** {{ $applicant->position }}
**Branch:** {{ $applicant->branch_name }}, {{ $applicant->city }}, {{ $applicant->state }}
**Date of Joining:** {{ \Carbon\Carbon::parse($applicant->date_of_joining)->format('d M Y') }}
**CTC:** ₹ {{ number_format($applicant->salary) }} per annum
</x-mail::panel>

Please find the detailed offer letter attached as a PDF. Kindly reply to confirm acceptance.

Thanks,
{{ config('app.name') }}
</x-mail::message>