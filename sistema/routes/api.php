<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::prefix('v1')->group(function () {
    Route::post('auth/login', [App\Http\Controllers\Api\AppController::class, 'login']);//->middleware('throttle:limite_email');           
    Route::group(['middleware' => 'auth:sanctum'], function() {        
        Route::get('auth/logout', [App\Http\Controllers\Api\AppController::class, 'logout']);
        Route::post('sync/upload', [App\Http\Controllers\Api\AppController::class, 'upload']);//sube marcaciones
        Route::post('sync/upload/images', [App\Http\Controllers\Api\AppController::class, 'upload_images']);//sube marcaciones + imagenes        
        Route::get('sync/download', [App\Http\Controllers\Api\AppController::class, 'download']);//descarga sqlite con datos
    });
});