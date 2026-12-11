<?php

namespace App\Providers\Filament;

use Filament\Pages\Dashboard;
use Filament\Widgets\AccountWidget;
use Filament\Pages;
use Filament\Panel;
use Filament\Widgets;
use Filament\PanelProvider;
use App\Http\Middleware\Admin;
use App\Filament\Pages\Profile;
use Filament\Navigation\MenuItem;
use App\Models\ProfessionCategory;
use Filament\Support\Colors\Color;
use Filament\Http\Middleware\Authenticate;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Cookie\Middleware\EncryptCookies;
use App\Filament\DevTeam\Resources\CourierResource;
use App\Filament\DevTeam\Resources\ProgramResource;
use App\Filament\DevTeam\Widgets\StaffsAvailability;
use App\Filament\DevTeam\Resources\RequesterResource;
use Illuminate\Routing\Middleware\SubstituteBindings;
use App\Filament\DevTeam\Resources\DepartmentResource;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use App\Filament\DevTeam\Resources\TranscriptTypeResource;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use App\Filament\DevTeam\Resources\TranscriptRequestResource;
use App\Filament\Registry\Resources\ResponseTemplateResource;
use App\Filament\DevTeam\Resources\ProfessionCategoryResource;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->passwordReset()
            ->colors([
                   'primary' => '#004282',
                   'secondary' => '#FF9524',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->resources([
                TranscriptTypeResource::class,
                TranscriptRequestResource::class,
                CourierResource::class,
                ProgramResource::class,
                ProfessionCategoryResource::class,
                RequesterResource::class,
                DepartmentResource::class,
                ResponseTemplateResource::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                AccountWidget::class,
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
                Admin::class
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
