<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ResearcherDashboardController;

// Public routes
Route::post('/login',           [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
Route::post('/verify-2fa',      [AuthController::class, 'verifyTwoFactor']);
Route::post('/resend-2fa',      [AuthController::class, 'resendTwoFactor']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',               [AuthController::class, 'me']);
    Route::put('/profile',          [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/logout-all',      [AuthController::class, 'logoutAll']);
    Route::delete('/account',       [AuthController::class, 'deleteAccount']);

// Researcher
Route::middleware('researcher')->group(function () {
    Route::get('/researcher/stats',                [ResearcherDashboardController::class, 'stats']);
    Route::get('/researcher/supervisions',         [ResearcherDashboardController::class, 'supervisions']);
    Route::get('/researcher/supervisions-per-year',[ResearcherDashboardController::class, 'supervisionsPerYear']);
});

    // Admin + Labo Director (dashboard only)
    Route::middleware('labo_director')->group(function () {
        Route::get('/dashboard/stats',                [DashboardController::class, 'stats']);
        Route::get('/dashboard/top-supervisors',      [DashboardController::class, 'topSupervisors']);
        Route::get('/dashboard/recent-interns',       [DashboardController::class, 'recentInterns']);
        Route::get('/dashboard/supervisions-per-year',[DashboardController::class, 'supervisionsPerYear']);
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