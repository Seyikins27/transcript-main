<?php

namespace App\Providers\Filament;

use Filament\Pages\Dashboard;
use Filament\Widgets\AccountWidget;
use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use Filament\Navigation\MenuItem;
use Filament\Support\Colors\Color;
use App\Filament\Requesters\Pages\Login;
use App\Filament\Requesters\Pages\Profile;
use Filament\Http\Middleware\Authenticate;
use App\Filament\Requesters\Pages\Register;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use App\Filament\Resources\TranscriptRequestResource;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use App\Filament\Requesters\Widgets\RequestsStatsOvervew;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;

class RequestersPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('requesters')
            ->path('requesters')
            ->login(Login::class)
            ->passwordReset()
            ->colors([
                   'primary' => '#004282',
                   'secondary' => '#FF9524',
            ])
            ->authGuard('requester')
            ->authPasswordBroker('requesters')
            ->discoverResources(in: app_path('Filament/Requesters/Resources'), for: 'App\\Filament\\Requesters\\Resources')
            ->discoverPages(in: app_path('Filament/Requesters/Pages'), for: 'App\\Filament\\Requesters\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->resources([
                TranscriptRequestResource::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Requesters/Widgets'), for: 'App\\Filament\\Requesters\\Widgets')
            ->widgets([
                AccountWidget::class,
                RequestsStatsOvervew::class,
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->userMenuItems([
                MenuItem::make()
                    ->label('Profile')
                    ->url(fn (): string => Profile::getUrl())
                    ->icon('heroicon-o-user'),
            ])
            ->registration(Register::class)
            // ->renderHook(
            //     'panels::auth.login.form.after',
            //     fn () => view('auth.socialite.umis-auth')
            // )
            ->favicon(asset('assets/images/favicon.png'))
            ->brandLogo(fn () => view('filament.logo'));
    }
}
