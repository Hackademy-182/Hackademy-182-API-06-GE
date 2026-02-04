<?php

namespace App\Providers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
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
        View::composer('partials.navbar', function ($view) {
            $genres = Cache::remember('jikan_genres', 3600, fn () => Http::get('https://api.jikan.moe/v4/genres/anime')->json('data') ?? []
            );
            $view->with('genres', $genres);
        });
    }
}
