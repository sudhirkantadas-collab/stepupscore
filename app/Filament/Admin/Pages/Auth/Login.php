<?php

namespace App\Filament\Admin\Pages\Auth;

use App\Enums\UserStatus;
use Filament\Auth\Http\Responses\Contracts\LoginResponse; // ✅ Correct namespace
use Filament\Auth\Pages\Login as BaseLogin;
use Illuminate\Validation\ValidationException;

class Login extends BaseLogin
{
    public function authenticate(): ?LoginResponse // ✅ Use the imported class
    {
        $response = parent::authenticate();

        /** @var \App\Models\User $user */
        $user = auth()->user();

        if (! $user->canLogin()) {
            auth()->logout();

            $message = match ($user->status) {
                UserStatus::INACTIVE  => 'Your account is inactive. Please contact the administrator.',
                UserStatus::SUSPENDED => 'Your account has been suspended. Please contact the administrator.',
                default               => 'You are not allowed to login.',
            };

            throw ValidationException::withMessages([
                'data.email' => $message,
            ]);
        }

        return $response;
    }
}