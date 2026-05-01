<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ResearcherDashboardController;
use App\Http\Controllers\LaboDirectorAnalyticsController;
use App\Http\Controllers\ResearcherController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\StudentController;

// ── Public routes ──────────────────────────────────────────────────────────
Route::post('/login',                  [AuthController::class, 'login']);
Route::post('/forgot-password',        [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',         [AuthController::class, 'resetPassword']);
Route::post('/verify-forgot-password', [AuthController::class, 'verifyForgotPasswordOtp']);
Route::post('/verify-2fa',             [AuthController::class, 'verifyTwoFactor']);
Route::post('/resend-2fa',             [AuthController::class, 'resendTwoFactor']);

// Google login
Route::get('/auth/google',             [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback',    [AuthController::class, 'handleGoogleCallback']);

// ── Protected routes (all roles) ───────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth & profile — every logged-in user
    Route::get('/me',               [AuthController::class, 'me']);
    Route::put('/profile',          [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/logout-all',      [AuthController::class, 'logoutAll']);
    Route::delete('/account',       [AuthController::class, 'deleteAccount']);

    // ── Admin only ─────────────────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::post('/create-user',        [AuthController::class, 'createUser']);
        Route::get('/admin/users',         [UserController::class, 'index']);
        Route::get('/admin/users/{id}',    [UserController::class, 'show']);
        Route::put('/admin/users/{id}',    [UserController::class, 'update']);
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);
    });

    // ── Labo Director only ─────────────────────────────────────────────────
    Route::middleware('role:labo_director')->group(function () {
        // Dashboard
        Route::get('/dashboard/stats',                 [DashboardController::class, 'stats']);
        Route::get('/dashboard/top-supervisors',       [DashboardController::class, 'topSupervisors']);
        Route::get('/dashboard/recent-interns',        [DashboardController::class, 'recentInterns']);
        Route::get('/dashboard/supervisions-per-year', [DashboardController::class, 'supervisionsPerYear']);

        // Analytics
        Route::get('/analytics/stats',                 [LaboDirectorAnalyticsController::class, 'stats']);
        Route::get('/analytics/by-status',             [LaboDirectorAnalyticsController::class, 'byStatus']);
        Route::get('/analytics/by-date-range',         [LaboDirectorAnalyticsController::class, 'byDateRange']);
        Route::get('/analytics/keywords',              [LaboDirectorAnalyticsController::class, 'keywords']);

        // Full CRUD on researchers, students, supervisions
        Route::apiResource('researchers',              ResearcherController::class);
        Route::apiResource('students',                 StudentController::class);
        Route::apiResource('supervisions',             SupervisionController::class);
    });

    // ── Labo Director + Labo Assistant (read access on supervisions/students) ──
    Route::middleware('role:labo_director,labo_assistant')->group(function () {
        Route::get('/students',                        [StudentController::class, 'index']);
        Route::get('/students/{student}',              [StudentController::class, 'show']);
        Route::get('/supervisions',                    [SupervisionController::class, 'index']);
        Route::get('/supervisions/{supervision}',      [SupervisionController::class, 'show']);
    });

    // ── Supervisor only ────────────────────────────────────────────────────
    Route::middleware('role:supervisor')->group(function () {
        Route::get('/my-supervisions',                 [SupervisionController::class, 'mySupervisions']);
        Route::post('/supervisions',                   [SupervisionController::class, 'store']);
        Route::put('/supervisions/{supervision}',      [SupervisionController::class, 'update']);
    });

    // ── Supervisor + Labo Director (researcher dashboard) ─────────────────
    Route::middleware('role:supervisor,labo_director')->group(function () {
        Route::get('/researcher/stats',                [ResearcherDashboardController::class, 'stats']);
        Route::get('/researcher/supervisions',         [ResearcherDashboardController::class, 'supervisions']);
        Route::get('/researcher/supervisions-per-year',[ResearcherDashboardController::class, 'supervisionsPerYear']);
    });
});