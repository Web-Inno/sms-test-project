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
        View::composer([
            'components.public-layout',
            'components.navbar',
            'components.footer',
            'pages.client.features.public.*',
        ], function ($view): void {
            $view->with('siteSettings', SiteSetting::first());
        });
    }
}
