<?php

namespace App\Socialite;

use Laravel\Socialite\Two\GithubProvider;

final class MockatooGitHubProvider extends GithubProvider
{
    use UsesMockatoo;
}
