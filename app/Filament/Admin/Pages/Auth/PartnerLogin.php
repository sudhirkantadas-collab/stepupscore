<?php

namespace App\Filament\Admin\Pages\Auth;

use App\Enums\Department;
use App\Enums\Gender;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Mail\PartnerOtpMail;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PartnerLogin extends BaseLogin
{
    public bool $showOtpField = false;
    public string $partnerEmail = '';

    public function mount(): void
    {
        parent::mount();

        if (Session::has('partner_otp_email')) {
            $this->partnerEmail = Session::get('partner_otp_email');
            $this->showOtpField = true;
        }
    }

    public static function getSlug(): string
    {
        return 'partner-login';
    }

    public function getTitle(): string
    {
        return ($this->showOtpField || Session::has('partner_otp_email'))
            ? 'Verify OTP'
            : 'Partner Login';
    }

    public function getHeading(): string
    {
        return ($this->showOtpField || Session::has('partner_otp_email'))
            ? 'Enter the OTP sent to your email'
            : 'Sign in to your partner account';
    }

    public function getSubheading(): string|HtmlString|null
    {
        if ($this->showOtpField || Session::has('partner_otp_email')) {
            $email = $this->partnerEmail ?: Session::get('partner_otp_email');

            return new HtmlString(
                'OTP sent to <strong>' . e($email) . '</strong>'
            );
        }

        return new HtmlString(
            '<a href="' . route('filament.admin.auth.login') . '" class="text-sm text-primary-600 hover:underline">← Back to Staff Login</a>'
        );
    }

    // ── Form ─────────────────────────────────────────────────────────────────

    public function form(Schema $schema): Schema
    {
        $showOtp = $this->showOtpField || Session::has('partner_otp_email');

        if ($showOtp) {
            return $schema
                ->components([
                    TextInput::make('otp')
                        ->label('One-Time Password')
                        ->placeholder('Enter the 6-digit OTP sent to your email')
                        ->numeric()
                        ->length(6)
                        ->required()
                        ->autofocus(),
                ])
                ->statePath('data');
        }

        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required()
                    ->autofocus()
                    ->autocomplete(),
            ])
            ->statePath('data');
    }

    // ── Authenticate ─────────────────────────────────────────────────────────

    public function authenticate(): ?LoginResponse
    {
        $showOtp = $this->showOtpField || Session::has('partner_otp_email');

        if ($showOtp) {
            if (empty($this->partnerEmail) && Session::has('partner_otp_email')) {
                $this->partnerEmail = Session::get('partner_otp_email');
            }

            return $this->verifyPartnerOtp();
        }

        $data  = $this->form->getState();
        $email = $data['email'];

        $user = User::where('email', $email)->first();

        // ✅ If user exists, must not be a staff member (admin/hr/etc)
        if ($user && ! in_array($user->user_role, [UserRole::PARTNER, UserRole::EXECUTIVE])) {
            throw ValidationException::withMessages([
                'data.email' => 'This email is registered as a staff account. Please use the staff login.',
            ]);
        }

        // ✅ If user exists and is suspended/inactive
        if ($user && ! $user->canLogin()) {
            throw ValidationException::withMessages([
                'data.email' => match ($user->status) {
                    UserStatus::INACTIVE  => 'Your account is inactive. Please contact the administrator.',
                    UserStatus::SUSPENDED => 'Your account has been suspended. Please contact the administrator.',
                    default               => 'You are not allowed to login.',
                },
            ]);
        }

        // ✅ If no user found — we will create one after OTP verification
        // Just generate and send OTP to the email directly
        if (! $user) {
            // Store email for new user creation after OTP verify
            Session::put('partner_otp_new_user', true);

            // Create a temporary user record to store OTP
            // OR generate OTP manually and store in session
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            Session::put('partner_otp_code', Hash::make($otp));
            Session::put('partner_otp_expires_at', now()->addMinutes(10)->timestamp);

            Mail::to($email)->send(new PartnerOtpMail(
                new User(['first_name' => 'Partner', 'last_name' => '']),
                $otp
            ));

            Log::info('New partner OTP sent to unregistered email: ' . $email . ' OTP: ' . $otp);
        } else {
            // Existing partner user
            Session::forget('partner_otp_new_user');
            $otp = $user->generateOtp();
            Mail::to($user->email)->send(new PartnerOtpMail($user, $otp));

            Log::info('Partner OTP sent to ' . $email . ' OTP: ' . $otp);
        }

        Session::put('partner_otp_email', $email);

        Notification::make()
            ->title('OTP Sent')
            ->body('OTP sent to ' . $email)
            ->success()
            ->send();

        $this->redirect(route('filament.admin.auth.partner-login'));

        return null;
    }

    // ── OTP Verification ─────────────────────────────────────────────────────

    protected function verifyPartnerOtp(): ?LoginResponse
    {
        $data  = $this->form->getState();
        $otp   = $data['otp'] ?? '';
        $email = $this->partnerEmail;

        // ── New user flow ────────────────────────────────────────────────────
        if (Session::get('partner_otp_new_user')) {
            $hashedOtp  = Session::get('partner_otp_code');
            $expiresAt  = Session::get('partner_otp_expires_at');

            if (
                ! $hashedOtp ||
                ! $expiresAt ||
                now()->timestamp > $expiresAt ||
                ! Hash::check($otp, $hashedOtp)
            ) {
                throw ValidationException::withMessages([
                    'data.otp' => 'Invalid or expired OTP. Please try again.',
                ]);
            }

            // ✅ Create new partner user
            $user = $this->createPartnerUser($email);

            // Clean up session
            Session::forget(['partner_otp_email', 'partner_otp_new_user', 'partner_otp_code', 'partner_otp_expires_at']);

            auth()->login($user);
            session()->regenerate();

            return app(LoginResponse::class);
        }

        // ── Existing user flow ───────────────────────────────────────────────
        $user = User::where('email', $email)->first();

        if (! $user || ! $user->isOtpValid($otp)) {
            throw ValidationException::withMessages([
                'data.otp' => 'Invalid or expired OTP. Please try again.',
            ]);
        }

        $user->clearOtp();
        auth()->login($user);
        Session::forget('partner_otp_email');
        session()->regenerate();

        return app(LoginResponse::class);
    }

    // ── Create new partner user ───────────────────────────────────────────────

    protected function createPartnerUser(string $email): User
    {
        // Generate a unique employee code
        $lastUser     = User::withTrashed()->latest('id')->first();
        $nextNumber   = $lastUser ? ((int) substr($lastUser->employee_code ?? 'EMP-0000', 4)) + 1 : 1;
        $employeeCode = 'EMP-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        // Extract name from email (before @)
        $namePart  = Str::before($email, '@');
        $firstName = Str::title(str_replace(['.', '_', '-'], ' ', $namePart));
        $lastName  = 'Partner';

        return User::create([
            'first_name'     => $firstName,
            'last_name'      => $lastName,
            'email'          => $email,
            'employee_code'  => $employeeCode,
            'user_role'      => UserRole::PARTNER,
            'status'         => UserStatus::ACTIVE,
            'password'       => Hash::make(Str::random(32)), // random unusable password
            'mobile_number'  => 'N/A',
            'date_of_birth'  => now()->subYears(25),
            'gender'         => Gender::MALE,
            'aadhaar_number' => '000000000000',
            'pan_number'     => 'AAAAA0000A',
            'state'          => 'N/A',
            'city'           => 'N/A',
            'address'        => 'N/A',
        ]);
    }

    // ── Resend OTP ───────────────────────────────────────────────────────────

    public function resendOtp(): void
    {
        $email = $this->partnerEmail ?: Session::get('partner_otp_email');
        $user  = User::where('email', $email)->first();

        if (Session::get('partner_otp_new_user') || ! $user) {
            // New user resend
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            Session::put('partner_otp_code', Hash::make($otp));
            Session::put('partner_otp_expires_at', now()->addMinutes(10)->timestamp);

            Mail::to($email)->send(new PartnerOtpMail(
                new User(['first_name' => 'Partner', 'last_name' => '']),
                $otp
            ));
        } else {
            // Existing user resend
            $otp = $user->generateOtp();
            Mail::to($user->email)->send(new PartnerOtpMail($user, $otp));
        }

        Notification::make()
            ->title('OTP Resent')
            ->body('A new OTP has been sent to ' . $email)
            ->success()
            ->send();
    }

    // ── Form Actions ─────────────────────────────────────────────────────────

    protected function getFormActions(): array
    {
        $showOtp = $this->showOtpField || Session::has('partner_otp_email');

        if ($showOtp) {
            return [
                Action::make('verify_otp')
                    ->label('Verify & Login')
                    ->submit('authenticate'),

                Action::make('resend_otp')
                    ->label('Resend OTP')
                    ->color('gray')
                    ->action('resendOtp'),

                Action::make('back')
                    ->label('← Back')
                    ->color('gray')
                    ->action(function () {
                        Session::forget([
                            'partner_otp_email',
                            'partner_otp_new_user',
                            'partner_otp_code',
                            'partner_otp_expires_at',
                        ]);
                        $this->showOtpField = false;
                        $this->partnerEmail = '';
                        $this->redirect(route('filament.admin.auth.partner-login'));
                    }),
            ];
        }

        return [
            Action::make('send_otp')
                ->label('Send OTP')
                ->submit('authenticate'),
        ];
    }
}