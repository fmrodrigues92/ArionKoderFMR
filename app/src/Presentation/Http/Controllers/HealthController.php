<?php

namespace ArionKoderFMR\Presentation\Http\Controllers;

use ArionKoderFMR\Application\DTOs\HealthCheckDTO;
use ArionKoderFMR\Application\UseCases\Health\GetHealthStatusUseCase;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Http\JsonResponse;

class HealthController
{
    public function __construct(
        private ApiResponse $apiResponse,
        private GetHealthStatusUseCase $getHealthStatusUseCase
    ) {}

    public function check(): JsonResponse
    {
        $dto = $this->getHealthStatusUseCase->execute();
        return $this->apiResponse->success($dto->toArray(), 'API is healthy');
    }
}