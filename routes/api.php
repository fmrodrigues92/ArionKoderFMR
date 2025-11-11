<?php

use ArionKoderFMR\Presentation\Http\Controllers\AuthController;
use ArionKoderFMR\Presentation\Http\Controllers\HealthController;
use ArionKoderFMR\Presentation\Http\Services\ApiResponse;
use Illuminate\Support\Facades\Route;

Route::get('/health', [HealthController::class, 'check']);

Route::post('/auth/login',  [AuthController::class, 'login']);
Route::get('/auth/me',      [AuthController::class, 'me'])->middleware('auth.token');
Route::post('/auth/logout', [AuthController::class, 'logout'])->middleware('auth.token');

Route::middleware('auth.token')->group(function () {

    // Any authenticated user
    Route::get('/role/member', function (ApiResponse $response) {
        $user = request()->user();

        return $response->success([
            'user' => $user,
            'role' => $user->role,
            'permission' => 'basic access',
        ], "Access granted: member-level");
    });

    // Only manager or admin
    Route::get('/role/manager', function (ApiResponse $response) {
        $user = request()->user();

        return $response->success([
            'user' => $user,
            'role' => $user->role,
            'permission' => 'project management',
        ], "Access granted: manager-level");
    })->middleware('role:manager_or_admin');

    // Only admin
    Route::get('/role/admin', function (ApiResponse $response) {
        $user = request()->user();

        return $response->success([
            'user' => $user,
            'role' => $user->role,
            'permission' => 'organization management',
        ], "Access granted: admin-level");
    })->middleware('role:admin');

    // Example of an endpoint that performs an "action" protected by admin
    Route::post('/role/admin-action', function (ApiResponse $response) {
        $user = request()->user();

        // Simulating some critical operation
        $action = 'Organization configuration reset performed.';

        return $response->success([
            'performed_by' => $user->email,
            'action' => $action,
        ], "Admin action executed");
    })->middleware('role:admin');
});