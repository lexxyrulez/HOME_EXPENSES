<?php

namespace App\Providers;

use App\Support\SeasonalTheme;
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
        View::composer(['layouts.app', 'dashboard'], function (\Illuminate\View\View $view): void {
            $view->with('seasonalTheme', SeasonalTheme::current());
        });
    }
}
