<?php

namespace ArionKoderFMR\Presentation\Http\Middleware;

use ArionKoderFMR\Application\Auth\TokenService;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Closure;
use Illuminate\Http\Request;

class AuthTokenMiddleware
{
    public function __construct(
        private TokenService $tokens,
        private ApiResponse $response
    ) {}

    public function handle(Request $request, Closure $next)
    {
        $auth = $request->header('Authorization', '');
        if (!str_starts_with($auth, 'Bearer ')) {
            return $this->response->error('UNAUTHORIZED', 'Missing bearer token', [], 401);
        }

        $token = trim(substr($auth, 7));
        $payload = $this->tokens->decode($token);
        if (!$payload) {
            return $this->response->error('UNAUTHORIZED', 'Invalid or expired token', [], 401);
        }

        $request->setUserResolver(fn() => (object)$payload);

        return $next($request);
    }
}
