<?php

namespace ArionKoderFMR\Presentation\Http\Controllers;

use ArionKoderFMR\Application\Auth\TokenService;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class AuthController
{
    public function __construct(
        private TokenService $tokens,
        private ApiResponse $response
    ) {}

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $mockUsers = collect(config('mock_users'));
        $user = $mockUsers->first(fn($u) => strtolower($u['email']) === strtolower($validated['email']));

        if (!$user) {
            return $this->response->error('INVALID_CREDENTIALS', 'Email not found', [], 401);
        }

        $payload = Arr::only($user, ['sub','email','role','orgId']);
        $payload['exp'] = time() + 60 * 60 * 4; // 4h

        $token = $this->tokens->issue($payload, 60*60*4);

        return $this->response->success([
            'token' => $token,
            'user'  => $payload,
        ], 'Logged in');
    }

    public function me(Request $request)
    {
        $user = $request->user();
        if (!$user) {
            return $this->response->error('UNAUTHORIZED', 'Not authenticated', [], 401);
        }
        return $this->response->success($user, 'Current user');
    }

    public function logout(Request $request)
    {
        $auth = $request->header('Authorization', '');
        if (str_starts_with($auth, 'Bearer ')) {
            $token = trim(substr($auth, 7));
            $this->tokens->revoke($token);
        }
        return $this->response->success([], 'Logged out');
    }
}
