<?php

use App\Http\Controllers\FaqController;
use App\Http\Controllers\PartnerApplicationController;
use App\Http\Controllers\PartnerProgramController;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Prism\Bedrock\Bedrock;
use Prism\Prism\Exceptions\PrismRateLimitedException;
use Prism\Prism\Prism;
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
