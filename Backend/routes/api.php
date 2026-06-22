<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\HealthrecordController;
use App\Http\Controllers\Api\Auth\AuthController;
use Illuminate\Support\Facades\Cookie;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::controller(HealthrecordController::class)->middleware(['auth'])->group(function (){
    Route::get('/pets/{id}/health-records', 'findByPet');
    Route::post('/pets/{id}/health-records', 'create');
    Route::get('/health-records/upcoming', 'findUpcoming');
    Route::get('/healthrecord/{id}', 'findById');
    Route::put('/healthrecord/{id}', 'update');
    Route::delete('/healthrecord/{id}', 'delete');
});

Route::controller(PetController::class)->middleware(['auth', 'csrf.api'])->group(function (){
    Route::get('/pets', 'findByUser');
    Route::get('/pets/{id}', 'findById');
    Route::post('/pets', 'create');
    Route::put('/pets/{id}', 'update');
    Route::delete('/pets/{id}', 'delete');
});

Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/user', [AuthController::class, 'getuser']);

    Route::get('pets/admin/{id}', [PetController::class, 'findByUserAdmin']);
    Route::get('/admin/upcoming/{id}', [HealthrecordController::class, 'findUpcomingAdmin']);
    Route::get('auth/admin/index', [AuthController::class, 'index']);
});

Route::get('/csrf-token', function () {
     Cookie::queue(
        'XSRF-TOKEN',
        csrf_token(),
        1440
    );
    return response()
        ->json(['success' => true])
        ->cookie('XSRF-TOKEN', csrf_token(), 60 * 24, '/', null, false, false);
});