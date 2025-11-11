<?php

namespace Tests\Unit;

use ArionKoderFMR\Application\Auth\TokenService;
use Tests\TestCase;

class TokenServiceTest extends TestCase
{
    /** @test */
    public function it_generates_and_validates_token()
    {
        $tokenService = new TokenService();

        $payload = [
            'sub' => 'user123',
            'email' => 'user@example.com',
            'role' => 'member',
            'orgId' => 'org456',
            'exp' => time() + 3600, // 1 hour expiration
        ];
        $token = $tokenService->issue($payload, 3600);
        $this->assertIsString($token);
        $this->assertNotEmpty($token);
        $decoded = $tokenService->decode($token);
        $this->assertNotNull($decoded);
        $this->assertEquals($payload['sub'], $decoded['sub']);
        $this->assertEquals($payload['email'], $decoded['email']);
        $this->assertEquals($payload['role'], $decoded['role']);
        $this->assertEquals($payload['orgId'], $decoded['orgId']);
    }

    /** @test */
    public function it_throws_exception_for_missing_required_fields()
    {
        $this->expectException(\InvalidArgumentException::class);
        $tokenService = new TokenService();
        $payload = [
            'email' => 'user@example.com',
            'role' => 'member',
            'orgId' => 'org456',
        ];
        $tokenService->issue($payload, 3600);
        $this->fail('Expected exception not thrown for missing required fields.');
    }

    /** @test */
    public function it_revokes_token()
    {
        $tokenService = new TokenService(); 

        $payload = [
            'sub' => 'user123',
            'email' => 'user@example.com',
            'role' => 'member',
            'orgId' => 'org456',
            'exp' => time() + 3600, // 1 hour expiration
        ];
        $token = $tokenService->issue($payload, 3600);
        $this->assertIsString($token);
        $decoded = $tokenService->decode($token);
        $this->assertNotNull($decoded);
        $tokenService->revoke($token);
        $decodedAfterRevoke = $tokenService->decode($token);
        $this->assertNull($decodedAfterRevoke);
    }

    /** @test */
    public function it_returns_null_for_expired_token()
    {
        $tokenService = new TokenService();

        $payload = [
            'sub' => 'user123',
            'email' => 'user@example.com',
            'role' => 'member',
            'orgId' => 'org456',
            'exp' => time() - 10, // already expired
        ];
        $token = $tokenService->issue($payload, 1); // 1 second
        sleep(2); // wait to ensure expiration
        $decoded = $tokenService->decode($token);
        $this->assertNull($decoded);
    }

}

    