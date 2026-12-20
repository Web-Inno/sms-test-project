<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        View::composer('*', function ($view): void {
            static $siteSettings;
            static $resolved = false;

            if (! $resolved) {
                $siteSettings = SiteSetting::first();
                $resolved = true;
            }

            $view->with('siteSettings', $siteSettings);
        });
    }
}
