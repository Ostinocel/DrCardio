<?php

use App\Http\Controllers\Api\PatientAuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    Route::post('register', [PatientAuthController::class, 'register']);
    Route::post('activate', [PatientAuthController::class, 'activate']);
    Route::post('login', [PatientAuthController::class, 'login']);
    // Mot de passe oublié
    Route::post('mot-de-passe-oublie', [PatientAuthController::class, 'requestPasswordReset']);
    Route::post('valider-reset-code', [PatientAuthController::class, 'validateResetCode']);
    Route::post('reinitialiser-mot-de-passe', [PatientAuthController::class, 'resetPassword']);
});
