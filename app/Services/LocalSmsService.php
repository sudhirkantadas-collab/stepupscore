<?php

namespace App\Services;

use App\Contracts\SmsServiceInterface;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;

class LocalSmsService implements SmsServiceInterface
{
    public function sendOtp(string $mobileNumber, string $otp): bool
    {
        // Log the OTP to the Laravel log for local development
        Log::info('LOCAL OTP (not sent via SMS)', [
            'mobile' => $mobileNumber,
            'otp' => $otp,
        ]);

        if (app()->environment('local')) {
            Notification::make()
                ->title('Local Development OTP')
                ->body("OTP for {$mobileNumber}: {$otp}")
                ->info()
                ->persistent()
                ->send();
        }

        return true;
    }
}
