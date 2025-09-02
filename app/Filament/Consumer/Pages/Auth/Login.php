<?php

namespace App\Filament\Consumer\Pages\Auth;

use App\Contracts\SmsServiceInterface;
use App\Models\Consumer;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;
use Filament\Actions\Action;
use Filament\Auth\Http\Responses\LoginResponse;
use Filament\Auth\Pages\Login as PagesLogin;
use Filament\Facades\Filament;
use Filament\Forms\Components\OneTimeCodeInput;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Exception;

class Login extends PagesLogin
{
    public bool $otpSent = false;

    protected int $codeExpiryMinutes = 4;
    protected int $maxOtpAttempts = 3;
    protected int $rateLimitDecayMinutes = 15;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('mobile_number')
                    ->label('Mobile Number')
                    ->placeholder('Enter your mobile number')
                    ->required()
                    ->rule('regex:/^[6-9]\d{9}$/')
                    ->validationMessages([
                        'required' => 'Mobile number is required.',
                        'regex' => 'Mobile number must be a valid Indian mobile number.'
                    ])
                    ->readOnly(fn() => $this->otpSent),

                OneTimeCodeInput::make('code')
                    ->label('Enter OTP')
                    ->required(fn() => $this->otpSent)
                    ->visible(fn() => $this->otpSent)
                    ->length(6)
                    ->placeholder('000000')
                    ->helperText(fn() => $this->otpSent ? 'OTP expires in ' . $this->codeExpiryMinutes . ' minutes' : null),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('send_otp')
                ->label($this->otpSent ? 'Resend OTP' : 'Send OTP')
                ->action('sendCode')
                ->disabled(fn() => $this->otpSent)
                ->visible(fn() => !$this->otpSent || $this->canResendOtp())
                ->color($this->otpSent ? 'gray' : 'primary'),

            Action::make('login')
                ->action('authenticate')
                ->disabled(fn() => !$this->otpSent)
                ->visible(fn() => $this->otpSent),

            Action::make('change_number')
                ->label('Change Number')
                ->action('resetForm')
                ->color('gray')
                ->size('sm')
                ->visible(fn() => $this->otpSent),
        ];
    }

    public function sendCode(SmsServiceInterface $smsService): void
    {
        $data = $this->form->getState();

        try {
            $mobileNumber = $data['mobile_number'];

            // Rate limiting check
            $rateLimitKey = "otp_send.{$mobileNumber}";

            if (RateLimiter::tooManyAttempts($rateLimitKey, $this->maxOtpAttempts)) {
                $seconds = RateLimiter::availableIn($rateLimitKey);

                Notification::make()
                    ->title('Too Many Attempts')
                    ->body("Please wait " . ceil($seconds / 60) . " minutes before requesting another OTP.")
                    ->danger()
                    ->persistent()
                    ->send();

                return;
            }

            // Generate OTP
            $code = $this->generateCode();

            $smsSent = $smsService->sendOtp($mobileNumber, $code);

            if (!$smsSent) {
                Notification::make()
                    ->title('SMS Sending Failed')
                    ->body('Unable to send OTP. Please try again later.')
                    ->danger()
                    ->send();

                return;
            }

            // Store OTP in session with expiry
            $this->storeOtpInSession($code);

            // Increment rate limit attempt
            RateLimiter::hit($rateLimitKey, $this->rateLimitDecayMinutes * 60);

            // Success notification
            Notification::make()
                ->title('OTP Sent Successfully')
                ->body("OTP has been sent to {$this->maskMobileNumber($mobileNumber)}")
                ->success()
                ->send();

            $this->otpSent = true;
            session(['filament_otp_last_sent' => now()]);
        } catch (Exception $e) {
            Notification::make()
                ->title('Error')
                ->body('An error occurred while sending OTP. Please try again.')
                ->danger()
                ->send();

            Log::error('OTP sending failed', [
                'error' => $e->getMessage(),
                'mobile' => $mobileNumber ?? 'unknown'
            ]);
        }
    }

    public function generateCode(): string
    {
        return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }

    protected function storeOtpInSession(string $code): void
    {
        session([
            'filament_otp_code' => Hash::make($code),
            'filament_otp_expires_at' => now()->addMinutes($this->codeExpiryMinutes),
            'filament_otp_attempts' => 0,
        ]);
    }

    public function verifyCode(string $code): bool
    {
        $hashedCode = session('filament_otp_code');
        $expiresAt = session('filament_otp_expires_at');
        $attempts = session('filament_otp_attempts', 0);

        // Check if OTP exists and hasn't expired
        if (!$hashedCode || !$expiresAt || now()->greaterThan($expiresAt)) {
            $this->clearOtpSession();

            Notification::make()
                ->title('OTP Expired')
                ->body('Your OTP has expired. Please request a new one.')
                ->warning()
                ->send();

            $this->resetForm();
            return false;
        }

        // Check attempt limit
        if ($attempts >= 3) {
            $this->clearOtpSession();

            Notification::make()
                ->title('Too Many Attempts')
                ->body('Too many incorrect attempts. Please request a new OTP.')
                ->danger()
                ->send();

            $this->resetForm();
            return false;
        }

        // Verify OTP
        if (!Hash::check($code, $hashedCode)) {
            session(['filament_otp_attempts' => $attempts + 1]);

            $remainingAttempts = 3 - ($attempts + 1);

            Notification::make()
                ->title('Invalid OTP')
                ->body("Incorrect OTP. {$remainingAttempts} attempts remaining.")
                ->danger()
                ->send();

            return false;
        }

        // Clear session on successful verification
        $this->clearOtpSession();
        return true;
    }

    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();

        try {
            $this->rateLimit(5);
        } catch (TooManyRequestsException $exception) {
            $this->getRateLimitedNotification($exception)?->send();
            return null;
        }

        try {
            $mobileNumber = $data['mobile_number'];
            $code = $data['code'] ?? '';

            if (!$this->verifyCode($code)) {
                return null;
            }

            // Find or create consumer
            $consumer = Consumer::firstOrCreate(
                ['mobile_number' => $mobileNumber],
                [
                    'name' => 'User',
                    'verified_at' => now(),
                ]
            );

            // Update verified_at if not set
            if (!$consumer->verified_at) {
                $consumer->update(['verified_at' => now()]);
            }

            // Login the user
            Filament::auth()->login($consumer);
            session()->regenerate();

            Notification::make()
                ->title('Login Successful')
                ->body('Welcome back!')
                ->success()
                ->send();

            return app(LoginResponse::class);
        } catch (Exception $e) {
            Log::error('Authentication failed', [
                'error' => $e->getMessage(),
                'mobile' => $mobileNumber ?? 'unknown'
            ]);

            Notification::make()
                ->title('Authentication Failed')
                ->body('An error occurred during login. Please try again.')
                ->danger()
                ->send();

            return null;
        }
    }

    // Helper methods
    public function resetForm(): void
    {
        $this->otpSent = false;
        $this->clearOtpSession();
        $this->form->fill([]);
    }

    protected function clearOtpSession(): void
    {
        session()->forget([
            'filament_otp_code',
            'filament_otp_expires_at',
            'filament_otp_attempts'
        ]);
    }

    protected function canResendOtp(): bool
    {
        $lastSent = session('filament_otp_last_sent');

        if (!$lastSent) {
            return true;
        }

        return now()->diffInSeconds($lastSent) > 60; // Allow resend after 1 minute
    }

    protected function maskMobileNumber(string $mobileNumber): string
    {
        if (strlen($mobileNumber) >= 10) {
            return substr($mobileNumber, 0, -6) . 'XXXXXX';
        }

        return 'XXXXXX';
    }
}
