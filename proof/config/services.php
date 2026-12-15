<?php

return [
    'mockatoo' => [
        'origin' => env('MOCKATOO_ORIGIN', 'https://app.mockatoo.globalunderdog.com'),
    ],
    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID', 'development-only'),
        'client_secret' => env('GITHUB_CLIENT_SECRET', 'development-only'),
        'redirect' => env('GITHUB_REDIRECT_URI', '/admin/oauth/callback/github'),
    ],
];
