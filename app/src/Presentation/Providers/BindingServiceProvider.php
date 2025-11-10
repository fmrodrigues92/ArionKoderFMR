<?php

namespace ArionKoderFMR\Presentation\Providers;

use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Support\ServiceProvider;

class BindingServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ApiResponse::class, fn() => new ApiResponse());
    }
}