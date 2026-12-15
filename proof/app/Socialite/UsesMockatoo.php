<?php

namespace App\Socialite;

use GuzzleHttp\Client;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Uri;
use LogicException;
use Psr\Http\Message\RequestInterface;

trait UsesMockatoo
{
    private string $authorizationUrl;

    public function useMockatoo(string $origin): void
    {
        $this->authorizationUrl = $origin.'/github/login/oauth/authorize';
        $stack = HandlerStack::create();
        $stack->push(Middleware::mapRequest(function (RequestInterface $request) use ($origin) {
            $uri = $request->getUri();
            $path = [
                'https://github.com/login/oauth/access_token' => '/github/login/oauth/access_token',
                'https://api.github.com/user' => '/github/api/v3/user',
                'https://api.github.com/user/emails' => '/github/api/v3/user/emails',
            ][(string) $uri->withQuery('')] ?? throw new LogicException('Unknown GitHub endpoint.');

            return $request->withUri(new Uri($origin.$path.'?'.$uri->getQuery()));
        }));
        $this->setHttpClient(new Client(['handler' => $stack, 'allow_redirects' => false]));
    }

    protected function buildAuthUrlFromBase($url, $state)
    {
        return parent::buildAuthUrlFromBase($this->authorizationUrl, $state);
    }
}
