<?php

namespace App\Providers;

use App\Services\UserViewConfigService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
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
        // Render (and similar PaaS) terminate TLS at their proxy: force HTTPS URLs in production
        if ($this->app->environment('production') && str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        Route::resourceVerbs([

            Paginator::useTailwind()
            
        ]);

        View::composer(['layouts.partials.header', 'layouts.partials.footer'], function ($view): void {
            $view->with([
                'navLinks' => app(UserViewConfigService::class)->navigationLinksFor(auth()->user()),
                'availableLocales' => config('app.available_locales', []),
                'currentLocale' => app()->getLocale(),
            ]);
        });
    }
}
