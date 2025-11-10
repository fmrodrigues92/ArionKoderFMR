<?php

namespace ArionKoderFMR\Presentation\Http\Controllers;

use ArionKoderFMR\Application\DTOs\HealthDTO;
use ArionKoderFMR\Application\UseCases\Health\GetHealthStatusUseCase;
use Tests\TestCase;

class GetHealthStatusUseCaseTest extends TestCase
{
    public function testHealthDto(): void
    {
        $dto = new HealthDTO(
            status: 'ok',
            version: '1.0.0',
            timestamp: '2024-01-01T00:00:00Z'
        );

        $this->assertEquals('ok', $dto->status);
        $this->assertEquals('1.0.0', $dto->version);
        $this->assertEquals('2024-01-01T00:00:00Z', $dto->timestamp);

        $array = $dto->toArray();
        $this->assertIsArray($array);
        $this->assertEquals([
            'status' => 'ok',
            'version' => '1.0.0',
            'timestamp' => '2024-01-01T00:00:00Z',
        ], $array);
    }

    public function testExecuteReturnsHealthDTO(): void
    {
        $useCase = new GetHealthStatusUseCase();
        $dto = $useCase->execute();

        $this->assertInstanceOf(HealthDTO::class, $dto);
        $this->assertEquals('ok', $dto->status);
        $this->assertNotEmpty($dto->version);
        $this->assertNotEmpty($dto->timestamp);
    }
}