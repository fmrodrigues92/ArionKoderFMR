<?php

namespace ArionKoderFMR\Application\DTOs;

class HealthDTO
{
    public function __construct(
        public string $status,
        public string $version,
        public string $timestamp
    )
    {}

    public function toArray(): array
    {
        return [
            'status' => $this->status,
            'version' => $this->version,
            'timestamp' => $this->timestamp,
        ];
    }
}