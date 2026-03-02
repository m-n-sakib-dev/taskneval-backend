<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::middleware('checkRole:superadmin,admin,user')->group(function () {
	Route::get('/all', [UserController::class, 'index']);
	Route::get('/{user}', [UserController::class, 'show']);
});


Route::post('/update', [UserController::class, 'update']);
