<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PetController;
use App\Http\Controllers\HealthrecordController;
use App\Http\Controllers\Api\Auth\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

/* Route::controller(HealthrecordController::class)->middleware(['auth'])->group(function (){
    Route::get('/api/pets/{id}/health-records', 'findByPet');
    Route::post('/api/pets/{id}/health-records', 'create');
    Route::get('/api/health-records/upcoming', 'findUpcoming');
    Route::get('/healthrecord/{id}', 'findById');
    Route::put('/healthrecord/{id}', 'update');
    Route::delete('/healthrecord/{id}', 'delete');
});

Route::controller(PetController::class)->middleware(['auth'])->group(function (){
    Route::get('/api/pets', 'findByUser');
    Route::get('/api/pets/{id}', 'findById');
    Route::post('/api/pets', 'create');
    Route::put('/api/pets/{id}', 'update');
    Route::delete('/api/pets/{id}', 'delete');
}); */

/* Route::post('/auth/register2', [AuthController::class, 'register']);
Route::post('/auth/login2', [AuthController::class, 'login']);

Route::middleware(['auth'])->group(function () {
    Route::post('auth2/logout', [AuthController::class, 'logout']);
    Route::get('auth2/user', [AuthController::class, 'getuserr']);
}); */
