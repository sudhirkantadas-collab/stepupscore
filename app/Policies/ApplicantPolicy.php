<?php

namespace App\Policies;

use App\Enums\ApplicantStatus;
use App\Models\Applicant;
use App\Models\User;

class ApplicantPolicy
{
    // ✅ Fixed - only Admin and HR can access
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->isAdmin() && ! $user->isHR()) {
            return false; // Executive, Banker blocked here
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Applicant $applicant): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Applicant $applicant): bool
    {
        return true;
    }

    public function delete(User $user, Applicant $applicant): bool
    {
        return true;
    }

    public function restore(User $user, Applicant $applicant): bool
    {
        return true;
    }

    public function forceDelete(User $user, Applicant $applicant): bool
    {
        return true;
    }

    public function sendOfferLetter(User $user, Applicant $applicant): bool
    {
        return $applicant->status === ApplicantStatus::INITIATED;
    }

    public function offerAccepted(User $user, Applicant $applicant): bool
    {
        return $applicant->status === ApplicantStatus::OFFERED;
    }

    public function offerRejected(User $user, Applicant $applicant): bool
    {
        return $applicant->status === ApplicantStatus::OFFERED;
    }

    public function sendJoiningLetter(User $user, Applicant $applicant): bool
    {
        return $applicant->status === ApplicantStatus::ACCEPTED;
    }

    public function sendAppointmentLetter(User $user, Applicant $applicant): bool
    {
        return $applicant->status === ApplicantStatus::JOINING_LETTER_SENT;
    }
}