<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeadPolicy
{
    use HandlesAuthorization;

    private function isAdminOrHr(User $user): bool
    {
        return in_array($user->user_role, [
            UserRole::ADMIN,
            UserRole::HR,
        ]);
    }

    private function isTelecaller(User $user): bool
    {
        return $user->user_role === UserRole::TELECALLER;
    }

    public function viewAny(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isTelecaller($user);
    }

    public function view(User $user, Lead $lead): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        // Telecaller can only view their own leads
        return $this->isTelecaller($user) && $lead->telecaller_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isTelecaller($user);
    }

    public function update(User $user, Lead $lead): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        // Telecaller can only edit their own leads
        return $this->isTelecaller($user) && $lead->telecaller_id === $user->id;
    }

    public function delete(User $user, Lead $lead): bool
    {
        return $this->isAdminOrHr($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }

    public function restore(User $user, Lead $lead): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }

    public function forceDelete(User $user, Lead $lead): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }
}