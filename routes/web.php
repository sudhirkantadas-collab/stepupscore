<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use Prism\Bedrock\Bedrock;
use Prism\Prism\Exceptions\PrismRateLimitedException;
use Prism\Prism\Prism;
use Prism\Prism\ValueObjects\ProviderRateLimit;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', function () {
    return view('home');
});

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
