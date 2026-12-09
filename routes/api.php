<?php

use App\Http\Controllers\Api\ApiAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/profile', [ApiAuthController::class, 'profile'])
        ->middleware('role:admin,super_admin,resident');

    Route::get('/admin/dashboard', [ApiAuthController::class, 'adminDashboard'])
        ->middleware('role:admin,super_admin');

    Route::get('/resident/dashboard', [ApiAuthController::class, 'residentDashboard'])
        ->middleware('role:resident');
});
