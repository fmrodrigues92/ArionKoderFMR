<?php

namespace Tests\Feature;

use ArionKoderFMR\Application\DTOs\HealthDTO;
use ArionKoderFMR\Application\UseCases\Health\GetHealthStatusUseCase;
use ArionKoderFMR\Presentation\Http\Controllers\HealthController;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Mockery;
use Tests\TestCase;

class HealthControllerTest extends TestCase
{
    public function test_returns_a_health_status_response()
    {
        $dto = Mockery::mock(HealthDTO::class);
        $dto->shouldReceive('toArray')->andReturn(['status' => 'ok']);

        // Mock of use case
        $useCase = Mockery::mock(GetHealthStatusUseCase::class);
        $useCase->shouldReceive('execute')->andReturn($dto);

        
        // Mock of response
        $response = Mockery::mock(ApiResponse::class);
        $response->shouldReceive('success')
            ->once()
            ->with(['status' => 'ok'], 'API is healthy')
            ->andReturn(response()->json(['success' => true, 'data' => ['status' => 'ok']]));
        
        $controller = new HealthController(
            $response,
            $useCase
        );

        // Call the controller's check method and capture the response
        $response = $controller->check();

        // Use Laravel's built-in HTTP test methods to assert the response
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertJson($response->getContent());
        $this->assertJsonStringEqualsJsonString(
            json_encode(['success' => true, 'data' => ['status' => 'ok']]),
            $response->getContent()
        );
    }
}