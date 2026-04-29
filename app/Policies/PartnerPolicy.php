<?php

namespace App\Policies;

use App\Models\Partner;
use App\Models\User;

class PartnerPolicy
{
    /**
     * Determine if the user can view the resource list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHR() || $user->isExecutive();
    }

    /**
     * Determine if the user can view a single partner record.
     */
    public function view(User $user, Partner $partner): bool
    {
        return $user->isAdmin() || $user->isHR() || $user->isExecutive();
    }

    /**
     * Determine if the user can create a partner.
     * Admin, HR and Executive can create.
     */
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isHR() || $user->isExecutive();
    }

    /**
     * Determine if the user can update a partner.
     * Only Admin and HR can edit.
     */
    public function update(User $user, Partner $partner): bool
    {
        return $user->isAdmin() || $user->isHR();
    }

    /**
     * Determine if the user can delete a partner.
     * Only Admin can delete.
     */
    public function delete(User $user, Partner $partner): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can restore a soft-deleted partner.
     */
    public function restore(User $user, Partner $partner): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine if the user can permanently delete a partner.
     */
    public function forceDelete(User $user, Partner $partner): bool
    {
        return $user->isAdmin();
    }
}