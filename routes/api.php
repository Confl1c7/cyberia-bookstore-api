<?php

use App\Http\Controllers\Api\V1\Auth\LogoutController;
use App\Http\Controllers\Api\V1\Auth\SendVerificationCodeController;
use App\Http\Controllers\Api\V1\Auth\VerifyCodeController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->name('v1.')
    ->group(function () {
        Route::prefix('auth')
            ->name('auth.')
            ->group(function () {
                Route::post('send-code', SendVerificationCodeController::class)->name('send-code');
                Route::post('verify-code', VerifyCodeController::class)->name('verify-code');

                Route::middleware('auth:sanctum')->group(function () {
                    Route::post('logout', LogoutController::class)->name('logout');
                });
            });
    });
