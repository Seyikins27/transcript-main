<?php

namespace App\Providers;

use App\Models\BucommsSetting;
use App\Models\TranscriptRequest;
use App\Observers\TranscriptRequestObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        BucommsSetting::applyToConfig();
        TranscriptRequest::observe(TranscriptRequestObserver::class);
    }
}
