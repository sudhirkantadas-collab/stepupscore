<?php

use App\Filament\Admin\Pages\Auth\PartnerLogin;
use App\Http\Controllers\CreditSubmissionController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PartnerApplicationController;
use App\Http\Controllers\PartnerProgramController;
use App\Models\Upload;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Prism\Bedrock\Bedrock;
use Prism\Prism\Exceptions\PrismRateLimitedException;
use Prism\Prism\ValueObjects\ProviderRateLimit;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/dashboard', function () {
    return view('index');
})->name('dashboard');

Route::get('/howitwork', function () {
    return view('howitwork');
})->name('working');

Route::get('/about', function () {
    return view('aboutus');
})->name('about');

Route::get('/refer&earn', function () {
    return view('refer_earn');
})->name('refer');

Route::get('/aboutpartner', function () {
    return view('about_partner');
})->name('aboutpartner');

Route::get('/training', function () {
    return view('training');
})->name('training');

Route::get('/partner-program',[PartnerProgramController::class,'index'])->name('partner-programe');
Route::post('/partner-apply', [PartnerApplicationController::class, 'store'])
    ->name('partner.store');
Route::get('/cibil', function () {
    return view('cibil');
})->name('cibil');

Route::get('/faq', [FaqController::class, 'index'])->name('faq');

Route::get('/blog', function () {
    return view('blog');
})->name('blog');

Route::get('/guarantee', function () {
    return view('guarantee');
})->name('guarantee');

Route::get('/diy', function () {
    return view('diy');
})->name('diy');

Route::get('/disclaimer', function () {
    return view('disclaimer');
})->name('disclaimer');

Route::get('/test', function () {
    try {
        $model = config('prism.providers.bedrock.model', 'eu.amazon.nova-micro-v1:0');

        $response = Prism::text()
            ->using(Bedrock::KEY, $model)
            ->withPrompt('Write a one-sentence bedtime story about a unicorn')
            ->asText();

        dd($response);
    } catch (PrismRateLimitedException $e) {
        $hit_limit = Arr::first($e->rateLimits, fn (ProviderRateLimit $rate_limit) => $rate_limit->remaining === 0);
        $input_token_limit = Arr::first($e->rateLimits, fn (ProviderRateLimit $rate_limit) => $rate_limit->name === 'input-tokens');

        dd($e->rateLimits, $hit_limit, $input_token_limit);
    }
});

Route::get('home', function () {
    return view('home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login',         [LoginController::class, 'showLoginForm'])->name('auth.login');
    Route::post('/login',        [LoginController::class, 'login'])->name('auth.login.submit');
    Route::get('/login/otp',     [LoginController::class, 'showOtpForm'])->name('auth.otp.form');
    Route::post('/login/otp',    [LoginController::class, 'verifyOtp'])->name('auth.otp.verify');
    Route::post('/login/resend', [LoginController::class, 'resendOtp'])->name('auth.otp.resend');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('auth.logout');

Route::get('/admin/partner-login', PartnerLogin::class)
    ->name('filament.admin.auth.partner-login')
    ->middleware('web');

// 👇 Upload download route
Route::get('/uploads/{upload}/download', function (Upload $upload) {
    abort_unless(
        auth()->check() && (
            auth()->user()->can('view', $upload) // 👈 uses UploadPolicy to check access
        ),
        403
    );

    abort_unless(Storage::disk('public')->exists($upload->file), 404);

    return Storage::disk('public')->download($upload->file, basename($upload->file));
})->middleware('auth')->name('upload.download');

Route::post('/credit/submit', [CreditSubmissionController::class, 'store'])
    ->name('credit.submit');