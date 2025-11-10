<?php

namespace ArionKoderFMR\Presentation\Http\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(
        mixed $data = [], 
        string $message = 'Success',
        array $meta = [],
        int $status = 200
    ): JsonResponse {
        
        //IF pagination
        if($data instanceof LengthAwarePaginator){
            $meta = [
                'page' => $data->currentPage(),
                'per_page' => $data->perPage(),
                'total' => $data->total(),
                'total_pages' => $data->lastPage()
            ];
            $data = $data->items();
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message,
            'meta' => $meta,
        ], $status);
    }

    public static function error(
        string $code,
        string $message,
        array $details = [],
        int $status = 400
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $details,
            ],
        ], $status);
    }
}