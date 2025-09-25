<?php

namespace App\Providers\Filament;

use App\Filament\Consumer\Pages\Auth\EditProfile;
use App\Filament\Consumer\Pages\Auth\Login;
use App\Http\Middleware\EnsureProfileCompleted;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ConsumerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('consumer')
            ->path('consumer')
            ->colors([
                'primary' => Color::Green,
            ])
            ->discoverResources(in: app_path('Filament/Consumer/Resources'), for: 'App\Filament\Consumer\Resources')
            ->discoverPages(in: app_path('Filament/Consumer/Pages'), for: 'App\Filament\Consumer\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Consumer/Widgets'), for: 'App\Filament\Consumer\Widgets')
            ->widgets([
                AccountWidget::class,
                // FilamentInfoWidget::class,
                \App\Filament\Consumer\Widgets\CibilScoreChart::class,
                // \App\Filament\Consumer\Widgets\UpcomingEventsWidget::class,

            ])
            ->authGuard('consumer')
            ->login(Login::class)
            ->profile(EditProfile::class, isSimple: false)
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                // EnsureProfileCompleted::class,
            ])
            ->brandLogo(asset('images/logo.png'))
            ->brandLogoHeight('3rem')
            ->favicon(asset('images/favicon.png'))
            ->topNavigation()
            ->viteTheme('resources/css/filament/consumer/theme.css');
    }
}
