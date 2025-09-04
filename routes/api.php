<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\TaskController;

Route::post('/tasks', [TaskController::class,'create']);
Route::get('/tasks', [TaskController::class,'index']);
Route::get('/tasks/{id}', [TaskController::class,'read']);
Route::put('/tasks/{id}', [TaskController::class,'update']);
Route::delete('/tasks/{id}', [TaskController::class,'delete']);

