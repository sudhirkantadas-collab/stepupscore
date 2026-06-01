<?php

namespace App\Filament\Admin\Pages\Auth;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Schemas\Schema;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        $user = User::where('email', $data['email'])->first();

        // Block partners from using this page
        if ($user?->user_role === UserRole::PARTNER) {
            throw ValidationException::withMessages([
                'data.email' => 'Partners must login via the Partner Portal.',
            ]);
        }

        // Block inactive/suspended accounts
        if ($user && ! $user->canLogin()) {
            throw ValidationException::withMessages([
                'data.email' => match ($user->status) {
                    UserStatus::INACTIVE  => 'Your account is inactive. Please contact the administrator.',
                    UserStatus::SUSPENDED => 'Your account has been suspended. Please contact the administrator.',
                    default               => 'You are not allowed to login.',
                },
            ]);
        }

        return parent::authenticate();
    }
}