<?php

use App\Http\Controllers\Api\TasKController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;


Route::apiResource('tasks', TasKController::class);
Route::get('users', [UserController::class, 'getUser']);
Route::post('user/create', [UserController::class, 'userCreate']);
Route::get('user/edit/{id}', [UserController::class, 'userEdit']);
Route::put('user/update/{id}', [UserController::class, 'userUpdate']);
Route::delete('user/destroy/{id}', [UserController::class, 'userDestroy']);