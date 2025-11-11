<?php

namespace ArionKoderFMR\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;

class RequireRoleMiddleware
{
    public function __construct(private ApiResponse $responder) {}

    public function handle(Request $request, Closure $next, string ...$allowedRoles)
    {
        $user = $request->user();
        if (!$user) {
            return $this->responder->error('UNAUTHORIZED', 'Not authenticated', [], 401);
        }

        // simple hierarchy: admin > manager > member
        $order = ['member' => 1, 'manager' => 2, 'admin' => 3];
        $u = $order[$user->role] ?? 0;
        $ok = false;
        foreach ($allowedRoles as $role) {
            if (($order[$role] ?? 99) <= $u && $user->role === $role) {
                $ok = true;
                break;
            }
            if ($role === 'manager_or_admin' && $u >= 2) {
                $ok = true;
                break;
            }
        }

        if (!$ok) {
            return $this->responder->error('FORBIDDEN', 'Insufficient role', [], 403);
        }

        return $next($request);
    }
}
