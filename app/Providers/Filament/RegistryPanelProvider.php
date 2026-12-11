<?php

namespace App\Providers\Filament;

use Filament\Pages\Dashboard;
use Filament\Widgets\AccountWidget;
use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use App\Http\Middleware\Handlers;
use Filament\Navigation\MenuItem;
use Filament\Support\Colors\Color;
use App\Filament\Registry\Pages\Profile;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use App\Filament\Registry\Widgets\TasksStatsOvervew;
use App\Filament\Registry\Widgets\AvailabilityStatus;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use App\Filament\DevTeam\Resources\TranscriptTypeResource;
use App\Filament\Registry\Widgets\DispatchersStatsOvervew;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\DevTeam\Resources\TranscriptRequestResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\RequesterVerificationResource;

class RegistryPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('registry')
            ->path('registry')
            ->login()
            ->passwordReset()
            ->colors([
                'primary' => '#004282',
                'secondary' => '#FF9524',
           ])
            ->discoverResources(in: app_path('Filament/Registry/Resources'), for: 'App\\Filament\\Registry\\Resources')
            ->discoverPages(in: app_path('Filament/Registry/Pages'), for: 'App\\Filament\\Registry\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->resources([
                TranscriptRequestResource::class,
                RequesterVerificationResource::class,
                NewsResource::class,
             ])
            ->discoverWidgets(in: app_path('Filament/Registry/Widgets'), for: 'App\\Filament\\Registry\\Widgets')
            ->widgets([
                AccountWidget::class,
                AvailabilityStatus::class,
                TasksStatsOvervew::class,
                DispatchersStatsOvervew::class,
                //Widgets\FilamentInfoWidget::class,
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
                Handlers::class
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
