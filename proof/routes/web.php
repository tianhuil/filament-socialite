<?php

use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Facades\Socialite;

Route::get('/', fn () => response(<<<'HTML'
<!doctype html><html><body><a href="/oauth/redirect/github">Sign in with GitHub</a></body></html>
HTML));

Route::get('/oauth/redirect/{provider}', fn (string $provider) => Socialite::driver($provider)->redirect());
