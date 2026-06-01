<?php

namespace App\Providers;

use App\Contracts\CibilReportExtractor;
use App\Models\Lead;
use App\Models\Partner;
use App\Models\Telecaller;
use App\Models\Upload;
use App\Policies\LeadPolicy;
use App\Policies\PartnerPolicy;
use App\Policies\TelecallerPolicy;
use App\Policies\UploadPolicy;
use App\Services\Extractors\CibilReportExtractorAgent;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CibilReportExtractor::class, CibilReportExtractorAgent::class);
    }

    public function boot(): void
    {
        Gate::policy(Partner::class, PartnerPolicy::class);
        Gate::policy(Telecaller::class, TelecallerPolicy::class);
        Gate::policy(Lead::class, LeadPolicy::class);
        Gate::policy(Upload::class, UploadPolicy::class); // 👈 added
    }
}