<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

// Login
Route::post('/login', [AuthController::class, 'login']);

// Event publik
Route::get('/public-events', [PesertaController::class, 'publicEvents']);

// Registrasi peserta
Route::post('/register', [PesertaController::class, 'register']);

// List peserta publik
Route::get('/peserta', [PesertaController::class, 'index']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth:api')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | AUTH
    |--------------------------------------------------------------------------
    */

    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('role:super_admin,admin,admin_view');

    /*
    |--------------------------------------------------------------------------
    | EVENT
    |--------------------------------------------------------------------------
    */

    Route::get('/events', [EventController::class, 'index'])
        ->middleware('role:super_admin,admin');

    Route::post('/events', [EventController::class, 'store'])
        ->middleware('role:super_admin,admin');

    Route::put('/events/{id}', [EventController::class, 'update'])
        ->middleware('role:super_admin,admin');

    Route::delete('/events/{id}', [EventController::class, 'destroy'])
        ->middleware('role:super_admin');

    /*
    |--------------------------------------------------------------------------
    | PESERTA
    |--------------------------------------------------------------------------
    */

    Route::post('/peserta', [PesertaController::class, 'store'])
        ->middleware('role:super_admin,admin');

    Route::put('/peserta/{id}', [PesertaController::class, 'update'])
        ->middleware('role:super_admin,admin');

    Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])
        ->middleware('role:super_admin,admin');

    /*
    |--------------------------------------------------------------------------
    | VIEW PESERTA
    |--------------------------------------------------------------------------
    */

    Route::get('/find-number/{nomor}', [PesertaController::class, 'findNumber'])
        ->middleware('role:super_admin,admin_view');

    /*
    |--------------------------------------------------------------------------
    | CHECKIN
    |--------------------------------------------------------------------------
    */

    Route::post('/checkin/{nomor}', [PesertaController::class, 'checkin'])
        ->middleware('role:super_admin,admin_view');

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->middleware('role:super_admin');

    Route::get('/users/{id}', [UserController::class, 'show'])
        ->middleware('role:super_admin');

    Route::post('/users', [UserController::class, 'store'])
        ->middleware('role:super_admin');

    Route::put('/users/{id}', [UserController::class, 'update'])
        ->middleware('role:super_admin');

    Route::delete('/users/{id}', [UserController::class, 'destroy'])
        ->middleware('role:super_admin');
});