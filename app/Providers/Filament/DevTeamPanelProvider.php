<?php

namespace App\Providers\Filament;

use App\Filament\Courier\Resources\CourierPriceResource;
use App\Filament\DevTeam\Pages\Profile;
use App\Filament\DevTeam\Widgets\StaffsAvailability;
use App\Filament\Pages\InternalCommunicationSettings;
use App\Filament\Pages\NotificationSettings;
use App\Filament\Pages\SystemEnvironmentSettings;
use App\Filament\Registry\Resources\ResponseTemplateResource;
use App\Filament\Resources\CountryResource;
use App\Filament\Resources\CourierAgentResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\RequesterVerificationResource;
use App\Filament\Resources\StateResource;
use App\Filament\Resources\UserResource;
use App\Filament\Widgets\AdminStatsOvervew;
use App\Http\Middleware\DevTeam;
use Croustibat\FilamentJobsMonitor\FilamentJobsMonitorPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\MenuItem;
use Filament\Pages;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class DevTeamPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('dev-team')
            ->path('dev-team')
            ->login()
            ->passwordReset()
            ->colors([
                'primary' => '#004282',
                'secondary' => '#FF9524',
             ])
            //  ->simplePageMaxContentWidth(MaxWidth::FourExtraLarge)
             ->plugins([FilamentJobsMonitorPlugin::make()])
            ->discoverResources(in: app_path('Filament/DevTeam/Resources'), for: 'App\\Filament\\DevTeam\\Resources')
            ->discoverPages(in: app_path('Filament/DevTeam/Pages'), for: 'App\\Filament\\DevTeam\\Pages')
            ->pages([
                Dashboard::class,
                InternalCommunicationSettings::class,
                SystemEnvironmentSettings::class,
                NotificationSettings::class,
            ])
            ->resources([
                CountryResource::class,
                CourierAgentResource::class,
                StateResource::class,
                ResponseTemplateResource::class,
                UserResource::class,
                CourierPriceResource::class,
                RequesterVerificationResource::class,
                NewsResource::class,
            ])
            ->discoverWidgets(in: app_path('Filament/DevTeam/Widgets'), for: 'App\\Filament\\DevTeam\\Widgets')
            ->widgets([
                AccountWidget::class,
                AdminStatsOvervew::class,
                StaffsAvailability::class,
                // Widgets\FilamentInfoWidget::class,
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
                DevTeam::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->renderHook(
                'panels::auth.login.form.after',
                fn () => view('auth.socialite.google')
            )
            ->userMenuItems([
                MenuItem::make()
                    ->label('Profile')
                    ->url(fn (): string => Profile::getUrl())
                    ->icon('heroicon-o-user'),
            ])
            ->favicon(asset('assets/images/favicon.png'))
            ->brandLogo(fn () => view('filament.logo'));
    }
}
