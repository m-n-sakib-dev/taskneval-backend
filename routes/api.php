<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::prefix('auth')->group(base_path('routes/v1/auth.php'));

    Route::middleware('auth:sanctum')->group(function () {
        Route::prefix('users')->group(base_path('routes/v1/users.php'));
        Route::prefix('tasks')->group(base_path('routes/v1/task.php'));
    });
});
