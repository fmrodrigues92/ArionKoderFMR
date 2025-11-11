<?php

namespace Tests\Feature\Auth;

use ArionKoderFMR\Application\Auth\TokenService;
use Mockery;
use Mockery\Mock;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /** @test */
    public function it_logs_in_with_mock_user()
    {
        $res = $this->postJson('/api/auth/login', [
            'email' => 'member@example100.com',
            'password' => 'anything',
        ]);

        $res->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['token','user' => ['sub','email','role','orgId','exp']],
            ]);
    }

    /** @test */
    public function it_fails_to_log_in_with_invalid_credentials()
    {
        $res = $this->postJson('/api/auth/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        $res->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                    'message' => 'Email not found',
                ]
            ]);
    }

    /** @test */
    public function it_retrieves_authenticated_user_info()
    {
        // First, log in to get the token
        $loginRes = $this->postJson('/api/auth/login', [
            'email' => 'member@example100.com',
            'password' => 'anything',
        ]);

        $token = $loginRes->json('data.token');

        // Now, access the /auth/me endpoint with the token
        $meRes = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->getJson('/api/auth/me');

        $meRes->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => ['sub','email','role','orgId','exp'],
            ]);
    }

    /** @test */
    public function it_logs_out_authenticated_user()
    {
        // First, log in to get the token
        $loginRes = $this->postJson('/api/auth/login', [
            'email' => 'member@example100.com',
            'password' => 'anything',
        ]);

        $token = $loginRes->json('data.token');

        // Now, log out using the token
        $logoutRes = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/auth/logout');

        $logoutRes->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [],
                'message' => 'Logged out',
            ]);
    }

    /** @test */
    public function it_fails_to_log_out_without_token()
    {
        $meRes = $this->getJson('/api/auth/me');

        $meRes->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHORIZED',
                    'message' => 'Missing bearer token',
                ]
            ]);
    }

    /** @test */
    public function it_fails_to_access_me_with_invalid_token()
    {
        $meRes = $this->withHeaders([
            'Authorization' => 'Bearer invalidtoken',
        ])->getJson('/api/auth/me');

        $meRes->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHORIZED',
                    'message' => 'Invalid or expired token',
                ]
            ]);
    }
}
