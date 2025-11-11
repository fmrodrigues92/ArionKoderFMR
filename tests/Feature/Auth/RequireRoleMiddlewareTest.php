<?php

namespace Tests\Feature\Auth;

use Tests\TestCase;

class RequireRoleMiddlewareTest extends TestCase
{
    private function getTokenForRole(string $role): string
    {
        $loginRes = $this->postJson('/api/auth/login', [
            'email' => match ($role) {
                'member' => 'member@example100.com',
                'manager' => 'pm@example100.com',
                'admin' => 'admin@example100.com',
            },
            'password' => 'password',
        ]);

        return $loginRes['data']['token'];
    }

    /** @test */
    public function it_allows_access_based_on_roles()
    {
        $roles = ['member', 'manager', 'admin'];

        foreach ($roles as $role) {
            // Test access to member endpoint
            $res = $this->withHeaders([
                'Authorization' => 'Bearer ' . $this->getTokenForRole($role),
            ])->getJson('/api/role/member');

            $res->assertStatus(200);

            // Test access to manager endpoint
            $res = $this->withHeaders([
                'Authorization' => 'Bearer ' . $this->getTokenForRole($role),
            ])->getJson('/api/role/manager');

            if (in_array($role, ['manager', 'admin'])) {
                $res->assertStatus(200);
            } else {
                $res->assertStatus(403);
            }

            // Test access to admin endpoint
            $res = $this->withHeaders([
                'Authorization' => 'Bearer ' . $this->getTokenForRole($role),
            ])->getJson('/api/role/admin');

            if ($role === 'admin') {
                $res->assertStatus(200);
            } else {
                $res->assertStatus(403);
            }
        }
    }
}