<?php

namespace ArionKoderFMR\Application\Auth;

use Illuminate\Support\Facades\Redis;

class TokenService
{
    private string $prefix = 'auth:token:'; // key = auth:token:{token}

    public function issue(array $payload, int $ttlSeconds = 3600): string
    {
        $required = ['sub','email','role','orgId'];
        foreach ($required as $r) {
            if (!array_key_exists($r, $payload)) {
                throw new \InvalidArgumentException("Missing required token field: {$r}");
            }
        }

        if (!isset($payload['exp'])) {
            $payload['exp'] = time() + $ttlSeconds;
        }
        
        // opaque base64 token (not JWT)
        $random = bin2hex(random_bytes(24));
        $token  = base64_encode($random);

        Redis::setex($this->prefix.$token, $ttlSeconds, json_encode($payload));

        return $token;
    }

    public function decode(string $token): ?array
    {
        $raw = Redis::get($this->prefix.$token);
        if (!$raw) {
            return null;
        }
        $payload = json_decode($raw, true) ?: null;
        if (!$payload) return null;

        if (isset($payload['exp']) && time() > (int)$payload['exp']) {
            $this->revoke($token);
            return null;
        }

        return $payload;
    }

    public function revoke(string $token): void
    {
        Redis::del($this->prefix.$token);
    }
}
