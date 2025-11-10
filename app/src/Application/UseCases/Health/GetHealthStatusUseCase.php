<?php

namespace ArionKoderFMR\Application\UseCases\Health;

use ArionKoderFMR\Application\DTOs\HealthDTO;

class GetHealthStatusUseCase
{
    public function execute(): HealthDTO
    {
        // Simulate fetching health status
        return new HealthDTO(
            status: 'ok',
            version: config('app.version', '0.1.0'),
            timestamp: now()->toISOString()
        );
    }
}
