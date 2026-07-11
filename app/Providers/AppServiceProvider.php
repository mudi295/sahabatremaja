<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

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
        // Make site settings available to every view (navbar, footer, SEO tags)
        // without each controller having to pass it manually.
        View::composer('*', function ($view) {
            $setting = null;
            if (Schema::hasTable('settings')) {
                $setting = Setting::first();
            }
            $view->with('globalSetting', $setting);
        });
    }
}
