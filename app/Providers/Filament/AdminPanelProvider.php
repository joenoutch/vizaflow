<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard as AppDashboard;
//use App\Filament\Pages\ApplicationReports;
use App\Filament\Resources\NoneResource\Pages\AcceptanceRateReports;
use App\Filament\Resources\NoneResource\Pages\RevenueReports;
use App\Filament\Resources\AdminResource\Pages\ApplicationReports;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('administrator') // /administrator = back-office
            // 🔹 Branding VizaFlow
            ->brandName('VizaFlow')
            ->brandLogo(asset('logo.jpg'))   // public/logo.jpg

            // 🔹 Thème (light/dark auto)
            ->darkMode(true)

            // 🔐 Auth Filament
            ->login()

            // 🎨 Couleurs principales
            ->colors([
                'primary' => Color::Teal,
                'danger'  => Color::Rose,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])

            // 📦 Découverte auto des ressources/pages/widgets
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')

            // ❗ On force l’utilisation de TON Dashboard custom
            ->pages([
                //App\Filament\Pages\Dashboard::class, //AppDashboard::class,
				AppDashboard::class,
				ApplicationReports::class,
				AcceptanceRateReports::class,
				RevenueReports::class,
            ])

            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
						
            // 🧱 Middleware HTTP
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
				'web',
				\App\Http\Middleware\SetAdminLocaleFromUser::class,
            ])
			
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
