<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ResearcherDashboardController;
use App\Http\Controllers\LaboDirectorAnalyticsController;

// Public routes
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
Route::post('/verify-forgot-password', [AuthController::class, 'verifyForgotPasswordOtp']); 
Route::post('/verify-2fa',      [AuthController::class, 'verifyTwoFactor']);
Route::post('/resend-2fa',      [AuthController::class, 'resendTwoFactor']);

//refresh token route
Route::post('/auth/refresh', [AuthController::class, 'refresh']);


//Google login 
Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',               [AuthController::class, 'me']);
    Route::put('/profile',          [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/logout-all',      [AuthController::class, 'logoutAll']);
    Route::delete('/account',       [AuthController::class, 'deleteAccount']);

    // Researcher only
    Route::middleware('researcher')->group(function () {
        Route::get('/researcher/stats',                [ResearcherDashboardController::class, 'stats']);
        Route::get('/researcher/supervisions',         [ResearcherDashboardController::class, 'supervisions']);
        Route::get('/researcher/supervisions-per-year',[ResearcherDashboardController::class, 'supervisionsPerYear']);
    });

    // Admin + Labo Director
    Route::middleware('labo_director')->group(function () {
        // Dashboard (same for admin and labo director)
        Route::get('/dashboard/stats',                [DashboardController::class, 'stats']);
        Route::get('/dashboard/top-supervisors',      [DashboardController::class, 'topSupervisors']);
        Route::get('/dashboard/recent-interns',       [DashboardController::class, 'recentInterns']);
        Route::get('/dashboard/supervisions-per-year',[DashboardController::class, 'supervisionsPerYear']);

        // Analytics
        Route::get('/analytics/stats',               [LaboDirectorAnalyticsController::class, 'stats']);
        Route::get('/analytics/by-status',           [LaboDirectorAnalyticsController::class, 'byStatus']);
        Route::get('/analytics/by-date-range',       [LaboDirectorAnalyticsController::class, 'byDateRange']);
        Route::get('/analytics/keywords',            [LaboDirectorAnalyticsController::class, 'keywords']);
    });

    // Admin only
    Route::middleware('admin')->group(function () {
        Route::get('/admin/users',         [UserController::class, 'index']);
        Route::get('/admin/users/{id}',    [UserController::class, 'show']);
        Route::put('/admin/users/{id}',    [UserController::class, 'update']);
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);
        Route::post('/create-user',        [AuthController::class, 'createUser']);
    });
});