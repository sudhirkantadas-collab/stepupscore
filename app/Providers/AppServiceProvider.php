<?php

namespace App\Providers;

use App\Contracts\CibilReportExtractor;
use App\Models\Partner;
use App\Policies\PartnerPolicy;
use App\Services\Extractors\CibilReportExtractorAgent;
use Illuminate\Support\Facades\Gate;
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
        // ✅ Register Partner policy
        Gate::policy(Partner::class, PartnerPolicy::class);
    }
}