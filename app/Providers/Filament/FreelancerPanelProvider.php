<?php

namespace App\Providers\Filament;

use App\Filament\Freelancer\Pages\Auth\EditProfile;
use Filament\Actions\Action;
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

class FreelancerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('freelancer')
            ->path('freelancer')
            ->spa()
            ->brandName('FC')
            ->brandLogo(fn() => view('filament.admin.logo'))
            ->brandLogoHeight('2rem')
            ->login()
            ->colors([
                'primary' => Color::Blue,
            ])
            ->topNavigation()
            ->registration()
            ->passwordReset()
            ->profile(EditProfile::class, isSimple: false)
            ->discoverResources(in: app_path('Filament/Freelancer/Resources'), for: 'App\Filament\Freelancer\Resources')
            ->discoverPages(in: app_path('Filament/Freelancer/Pages'), for: 'App\Filament\Freelancer\Pages')
            ->pages([
                // Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Freelancer/Widgets'), for: 'App\Filament\Freelancer\Widgets')
            ->viteTheme('resources/css/filament/freelancer/theme.css')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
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
            ])
            ->databaseNotifications()
            ->databaseNotificationsPolling('30s');
    }
}
