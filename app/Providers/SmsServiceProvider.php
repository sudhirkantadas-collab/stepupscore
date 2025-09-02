<?php

namespace App\Providers;

use App\Contracts\SmsServiceInterface;
use App\Services\LocalSmsService;
use App\Services\Text2IndiaSmsService;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SmsServiceInterface::class, function ($app) {
            if (app()->environment('local')) {
                return new LocalSmsService();
            }
            return new Text2IndiaSmsService();
        });
    }
}
