<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MetaController;
use App\Http\Controllers\Api\ApplicationController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Auth
Route::post('auth/login', [AuthController::class, 'login']);

// Tout ce qui suit nécessite un token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('auth/logout', [AuthController::class, 'logout']);

    // Métadonnées (pays, types de visas)
    Route::get('countries', [MetaController::class, 'countries']);
    Route::get('visa-types', [MetaController::class, 'visaTypes']);

    // Applications
    Route::get('applications', [ApplicationController::class, 'index']);
    Route::get('applications/{application}', [ApplicationController::class, 'show']);
    Route::post('applications', [ApplicationController::class, 'store']);

    // Paiements
    Route::post('applications/{application}/payments/initiate', [PaymentController::class, 'initiateMobileMoney']);
});
