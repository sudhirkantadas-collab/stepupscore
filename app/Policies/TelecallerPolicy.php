<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Telecaller;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TelecallerPolicy
{
    use HandlesAuthorization;

    private function isAdminOrHr(User $user): bool
    {
        return in_array($user->user_role, [ // 👈 user_role not role
            UserRole::ADMIN,
            UserRole::HR,
        ]);
    }

    private function isTelecaller(User $user): bool
    {
        return $user->user_role === UserRole::TELECALLER; // 👈 user_role not role
    }

    public function viewAny(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isTelecaller($user);
    }

    public function view(User $user, Telecaller $telecaller): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        return $this->isTelecaller($user) && $telecaller->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isTelecaller($user);
    }

    public function update(User $user, Telecaller $telecaller): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        return $this->isTelecaller($user) && $telecaller->created_by === $user->id;
    }

    public function delete(User $user, Telecaller $telecaller): bool
    {
        return $this->isAdminOrHr($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->user_role === UserRole::ADMIN; // 👈 user_role not role
    }

    public function restore(User $user, Telecaller $telecaller): bool
    {
        return $user->user_role === UserRole::ADMIN; // 👈 user_role not role
    }

    public function forceDelete(User $user, Telecaller $telecaller): bool
    {
        return $user->user_role === UserRole::ADMIN; // 👈 user_role not role
    }
}