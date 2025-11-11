<?php

namespace ArionKoderFMR\Exceptions;

use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    public function render($request, Throwable $e)
    {
        $response = app(ApiResponse::class);

        return $response->error(
            code: class_basename($e),
            message: config('app.debug')
                ? $e->getMessage()
                : 'An unexpected error occurred',
            details: config('app.debug') ? [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ] : [],
            status: $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500
        );
    }
}
