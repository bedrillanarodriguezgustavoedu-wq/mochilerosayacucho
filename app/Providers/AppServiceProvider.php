<?php

namespace App\Providers;

use App\Models\Package;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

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
        View::composer('partials.public-footer', function (ViewInstance $view): void {
            $view->with(
                'footerPackages',
                Package::query()
                    ->where('is_published', true)
                    ->orderByDesc('is_featured')
                    ->orderByDesc('created_at')
                    ->orderByDesc('id')
                    ->limit(4)
                    ->get(['id', 'name', 'slug']),
            );
        });
    }
}
