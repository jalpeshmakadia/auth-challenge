<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{
    InviteController,
    MagicLinkController,
    EmailOtpController,
    ProfileController,
    InterestsController,
    PillarsController
};

Route::post('/invite', [InviteController::class, 'store']); // Admin action

// Flow 1 — Magic Link
Route::get('/magic-link/user', [MagicLinkController::class, 'showUserByToken']); // ?token=

// Flow 2 — Email + OTP
Route::get('/verify-email', [EmailOtpController::class, 'verifyEmail']); // ?email=
Route::get('/send-otp', [EmailOtpController::class, 'sendOtp']);         // ?email=
Route::get('/verify-otp', [EmailOtpController::class, 'verifyOtp']);     // ?email=&otp=

// Common authenticated steps for both flows
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/profile', [ProfileController::class, 'update']);

    Route::get('/wellness-interests', [InterestsController::class, 'index']);
    Route::post('/wellness-interests', [InterestsController::class, 'store']);

    Route::get('/wellbeing-pillars', [PillarsController::class, 'index']);
    Route::post('/wellbeing-pillars', [PillarsController::class, 'store']);
});
