<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;



Route::middleware('checkRole:superadmin,admin')->group(function () {
	Route::post('/create', [TaskController::class, 'store']); //create new task by admin and superadmin
	Route::get('/all', [TaskController::class, 'index']); //get all task by superadmin and admin
	Route::patch('/{task}', [TaskController::class, 'update']); //update task by admin
	Route::delete('/{task}', [TaskController::class, 'delete']);
});

Route::get('/', [TaskController::class, 'getMyTasks']); //get user assigned task
Route::get('/{task}', [TaskController::class, 'show']); //details of specific task
Route::patch('/{task}/status', [TaskController::class, 'updateStatus']); //update only status by assigned user
