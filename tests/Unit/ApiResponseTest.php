<?php

namespace Tests\Unit;

use Tests\TestCase;

class ApiResponseTest extends TestCase
{
    public function test_returns_a_success_json_response()
    {
        $apiResponse = new \ArionKoderFMR\Presentation\Http\Services\ApiResponse();

        $response = $apiResponse->success(
            data: ['key' => 'value'],
            message: 'Operation successful',
            meta: ['additional' => 'info'],
            status: 200
        );

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertJson($response->getContent());
        $this->assertJsonStringEqualsJsonString(
            json_encode([
                'success' => true,
                'data' => ['key' => 'value'],
                'message' => 'Operation successful',
                'meta' => ['additional' => 'info'],
            ]),
            $response->getContent()
        );  
    }


    public function test_returns_an_error_json_response()
    {
        $apiResponse = new \ArionKoderFMR\Presentation\Http\Services\ApiResponse();

        $response = $apiResponse->error(
            code: 'ERROR_CODE',
            message: 'An error occurred',
            details: ['detail1', 'detail2'],
            status: 400
        );

        $this->assertEquals(400, $response->getStatusCode());
        $this->assertJson($response->getContent());
        $this->assertJsonStringEqualsJsonString(
            json_encode([
                'success' => false,
                'error' => [
                    'code' => 'ERROR_CODE',
                    'message' => 'An error occurred',
                    'details' => ['detail1', 'detail2'],
                ],
            ]),
            $response->getContent()
        );  
    }

    public function test_success_response_handles_pagination()
    {
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            items: collect([['id' => 1], ['id' => 2]]),
            total: 10,
            perPage: 2,
            currentPage: 1,
            options: []
        );

        $apiResponse = new \ArionKoderFMR\Presentation\Http\Services\ApiResponse();

        $response = $apiResponse->success(
            data: $paginator,
            message: 'Paginated data',
            status: 200
        );

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertJson($response->getContent());
        $this->assertJsonStringEqualsJsonString(
            json_encode([
                'success' => true,
                'data' => [['id' => 1], ['id' => 2]],
                'message' => 'Paginated data',
                'meta' => [
                    'page' => 1,
                    'per_page' => 2,
                    'total' => 10,
                    'total_pages' => 5
                ],
            ]),
            $response->getContent()
        );  
    }
}