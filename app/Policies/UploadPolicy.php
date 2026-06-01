<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Upload;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UploadPolicy
{
    use HandlesAuthorization;

    private function isAdminOrHr(User $user): bool
    {
        return in_array($user->user_role, [
            UserRole::ADMIN,
            UserRole::HR,
        ]);
    }

    private function isPartner(User $user): bool
    {
        return $user->user_role === UserRole::PARTNER;
    }

    public function viewAny(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isPartner($user);
    }

    public function view(User $user, Upload $upload): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        return $this->isPartner($user) && $upload->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $this->isAdminOrHr($user) || $this->isPartner($user);
    }

    public function update(User $user, Upload $upload): bool
    {
        if ($this->isAdminOrHr($user)) {
            return true;
        }

        return $this->isPartner($user) && $upload->user_id === $user->id;
    }

    public function delete(User $user, Upload $upload): bool
    {
        return $this->isAdminOrHr($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }

    public function restore(User $user, Upload $upload): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }

    public function forceDelete(User $user, Upload $upload): bool
    {
        return $user->user_role === UserRole::ADMIN;
    }
}