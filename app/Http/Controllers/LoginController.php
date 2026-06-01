<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Mail\PartnerOtpMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class LoginController extends Controller
{
    // ── Show login form ──────────────────────────────────────────────────────

    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    // ── Handle login submission ──────────────────────────────────────────────

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required_if:login_type,password'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! $user->canLogin()) {
            return back()->withErrors(['email' => 'Invalid credentials or account is inactive.']);
        }

        // ── Partner → OTP flow ───────────────────────────────────────────────
        if ($user->user_role === UserRole::PARTNER) {
            $otp = $user->generateOtp();
            Mail::to($user->email)->send(new PartnerOtpMail($user, $otp));

            // Store email in session to use on OTP verify screen
            session(['partner_otp_email' => $user->email]);

            return redirect()->route('auth.otp.form')
                ->with('status', 'OTP sent to your registered email address.');
        }

        // ── Everyone else → password flow ────────────────────────────────────
        $request->validate([
            'password' => ['required'],
        ]);

        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Invalid email or password.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('filament.admin.pages.dashboard'));
    }

    // ── Show OTP form ────────────────────────────────────────────────────────

    public function showOtpForm(): View
    {
        abort_unless(session()->has('partner_otp_email'), 403);

        return view('auth.otp');
    }

    // ── Verify OTP ───────────────────────────────────────────────────────────

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $email = session('partner_otp_email');
        $user  = User::where('email', $email)->first();

        if (! $user || ! $user->isOtpValid($request->otp)) {
            return back()->withErrors(['otp' => 'Invalid or expired OTP.']);
        }

        $user->clearOtp();
        Auth::login($user);
        session()->forget('partner_otp_email');
        $request->session()->regenerate();

        return redirect()->intended(route('filament.admin.pages.dashboard'));
    }

    // ── Resend OTP ───────────────────────────────────────────────────────────

    public function resendOtp(Request $request): RedirectResponse
    {
        $email = session('partner_otp_email');
        $user  = User::where('email', $email)->first();

        abort_unless($user && $user->user_role === UserRole::PARTNER, 403);

        $otp = $user->generateOtp();
        Mail::to($user->email)->send(new PartnerOtpMail($user, $otp));

        return back()->with('status', 'A new OTP has been sent to your email.');
    }

    // ── Logout ───────────────────────────────────────────────────────────────

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}