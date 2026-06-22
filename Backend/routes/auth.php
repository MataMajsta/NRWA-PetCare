<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;


Route::post('/auth2/register', [AuthController::class, 'register']);
Route::post('/auth2/login', [AuthController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::post('auth2/logout', [AuthController::class, 'logout']);
    Route::get('auth2/user', [AuthController::class, 'getuserr']);
});