<?php

namespace App\Providers;

use App\Services\UserViewConfigService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Route;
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
