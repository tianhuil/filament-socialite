<?php

namespace App\Providers;

use App\Socialite\MockatooGitHubProvider;
use Illuminate\Support\ServiceProvider;
use Laravel\Socialite\Facades\Socialite;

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
        if (app()->environment('production')) {
            return;
        }

        Socialite::extend('github', fn ($app) => tap(new MockatooGitHubProvider(
            $app['request'],
            'mockatoo',
            'mockatoo-secret',
            url('/admin/oauth/callback/github'),
        ), fn (MockatooGitHubProvider $provider) => $provider->useMockatoo(
            rtrim(config('services.mockatoo.origin'), '/'),
        )));
    }
}
