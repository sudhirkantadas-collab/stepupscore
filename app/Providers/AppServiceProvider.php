<?php

namespace App\Providers;

use App\Contracts\CibilReportExtractor;
use App\Services\Extractors\CibilReportExtractorAgent;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(CibilReportExtractor::class, CibilReportExtractorAgent::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
