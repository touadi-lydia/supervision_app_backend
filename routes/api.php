<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use App\Http\Controllers\ResearchSupervisionController;
use App\Http\Controllers\ResearcherController;
use App\Http\Controllers\ProjectSupervisionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LandingPageController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ResearcherDashboardController;
use App\Http\Controllers\LaboDirectorAnalyticsController;
//use App\Http\Controllers\ResearcherController; i used my controllers 
//use App\Http\Controllers\SupervisionController;


// ── Public routes ──────────────────────────────────────────────────────────
Route::post('/login',                  [AuthController::class, 'login']);
Route::post('/forgot-password',        [AuthController::class, 'forgotPassword']);
Route::post('/reset-password',         [AuthController::class, 'resetPassword']);

//? landing page 

Route::get('/landing-page/supervisions',[LandingPageController::class,'send_supervisions']);
Route::get('/landing-page/researchers',[LandingPageController::class,'send_supervisors']);
Route::get('/landing-page/numbers',[LandingPageController::class,'send_numbers']);

// Google login
Route::get('/auth/google',             [AuthController::class, 'redirectToGoogle']);
Route::get('/auth/google/callback',    [AuthController::class, 'handleGoogleCallback']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',               [AuthController::class, 'me']);
    Route::put('/profile',          [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/logout-all',      [AuthController::class, 'logoutAll']);
    Route::delete('/account',       [AuthController::class, 'deleteAccount']); 
    });

// admin,labo_director,labo_assistant they have the right of all cruds 
 Route::middleware(['auth:sanctum', 'role:admin,labo_director,labo_assistant'])->group(function () {
    Route::get('/users',[ResearcherController::class,'index']);
    Route::get('/users/filter-options', [ResearchSupervisionController::class, 'filterOptions']); // returns the list of researchers and supervisors
    Route::get('/users/getresearchers',[ResearcherController::class,'sendResearchers']);
    Route::get('/users/{id}',[ResearcherController::class,'show']);
    Route::put('/users/{id}',[ResearcherController::class,'update']); 
    Route::post('/users',[ResearcherController::class, 'store']);  

    Route::get('/projectsupervisions',[ProjectSupervisionController::class,'index']);
    Route::get('/projectsupervisions/filter-options', [ProjectSupervisionController::class, 'filterOptions']); // returns the list of students and supervisors
    Route::get('/projectsupervisions/getresearchers',[ProjectSupervisionController::class,'sendResearchers']);
    Route::get('/projectsupervisions/getstudents',[ProjectSupervisionController::class,'sendStudents']);
    Route::get('/projectsupervisions/{id}',[ProjectSupervisionController::class,'show']);
    Route::put('/projectsupervisions/{id}',[ProjectSupervisionController::class,'update']);
    Route::post('/projectsupervisions',[ProjectSupervisionController::class, 'store']); 

    // Research supervisions - only mine
    Route::get('/m/projectsupervisions/filter-options',  [ProjectSupervisionController::class, 'filterOptions']);
    Route::get('/m/researchsupervisions/filter-options', [ResearchSupervisionController::class, 'filterOptions']);
    Route::get('/m/projectsupervisions/getresearchers',  [ProjectSupervisionController::class, 'sendResearchers']);
    Route::get('/m/projectsupervisions/getstudents',     [ProjectSupervisionController::class, 'sendStudents']);
    Route::get('/m/researchsupervisions/getresearchers-phd',  [ResearchSupervisionController::class, 'sendResearchersAndPhdStudents']);

     Route::get('/m/projectsupervisions',          [ProjectSupervisionController::class, 'myIndex']);
    Route::get('/m/projectsupervisions/{id}',     [ProjectSupervisionController::class, 'show']);
    // Research supervisions - only mine
    Route::get('/m/researchsupervisions',         [ResearchSupervisionController::class, 'myIndex']);
    Route::get('/m/researchsupervisions/{id}',    [ResearchSupervisionController::class, 'show']);

    Route::get('/researchsupervisions',[ResearchSupervisionController::class,'index']);
    Route::get('/researchsupervisions/filter-options', [ResearchSupervisionController::class, 'filterOptions']); // returns the list of researchers and supervisors
    Route::get('/researchsupervisions/getresearchers-phd', [ResearchSupervisionController::class, 'sendResearchersAndPhdStudents']); // returns the list of researchers and supervisors
    Route::get('/researchsupervisions/{id}',[ResearchSupervisionController::class,'show']); 
    Route::put('/researchsupervisions/{id}',[ResearchSupervisionController::class,'update']);
    Route::post('/researchsupervisions',[ResearchSupervisionController::class, 'store']);
     

    Route::get('/students',[StudentController::class,'index']);
    Route::get('/students/getstudents',[StudentController::class,'sendStudents']);
    Route::put('/students/{id}',[StudentController::class,'update'])->where('id', '.*'); // allows slashes in the id 
    Route::get('/students/{id}',[StudentController::class,'sendStudent'])->where('id', '.*'); // allows slashes in the id 
    Route::post('/students',[StudentController::class, 'store']);
});


//? now the supervisors apis  
   Route::middleware(['auth:sanctum', 'role:supervisor,admin,labo_director,labo_assistant'])->group(function () {

    // Project supervisions - only mine
    Route::get('/my/projectsupervisions/filter-options',  [ProjectSupervisionController::class, 'filterOptions']); 
    Route::get('/my/researchsupervisions/filter-options', [ResearchSupervisionController::class, 'filterOptions']); 
    Route::get('/my/projectsupervisions/getresearchers',  [ProjectSupervisionController::class, 'sendResearchers']); 
    Route::get('/my/projectsupervisions/getstudents',     [ProjectSupervisionController::class, 'sendStudents']); 
    Route::get('/my/researchsupervisions/getresearchers-phd',  [ResearchSupervisionController::class, 'sendResearchersAndPhdStudents']); 

    Route::get('/my/projectsupervisions',          [ProjectSupervisionController::class, 'myIndex']); 
    Route::get('/my/projectsupervisions/{id}',     [ProjectSupervisionController::class, 'show']); 
    Route::put('/my/projectsupervisions/{id}',     [ProjectSupervisionController::class, 'myupdate']);
    Route::post('/my/projectsupervisions',         [ProjectSupervisionController::class, 'mystore']);

    // Research supervisions - only mine
    Route::get('/my/researchsupervisions',         [ResearchSupervisionController::class, 'myIndex']); 
    Route::get('/my/researchsupervisions/{id}',    [ResearchSupervisionController::class, 'show']); 
    Route::put('/my/researchsupervisions/{id}',    [ResearchSupervisionController::class, 'myupdate']); 
    Route::post('/my/researchsupervisions',        [ResearchSupervisionController::class, 'mystore']);

    // supervisors can view edit add students 
    Route::get('/my/students',[StudentController::class,'index']);
    Route::get('/my/students/getstudents',[StudentController::class,'sendStudents']); 
    Route::get('/my/students/{id}',[StudentController::class,'sendStudent'])->where('id', '.*'); // allows slashes in the id 
    Route::put('/my/students/{id}',[StudentController::class,'update'])->where('id', '.*'); // allows slashes in the id 
    Route::post('/my/students',[StudentController::class, 'store']);

    });
 
    // ── Admin only (create/delete users) ───────────────────────────────────
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/create-user',        [AuthController::class, 'createUser']);
    Route::get('/admin/users',         [UserController::class, 'index']);
    Route::get('/admin/users/{id}',    [UserController::class, 'show']);
    Route::put('/admin/users/{id}',    [UserController::class, 'update']);
    Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);
});

    // ── Labo Director only ─────────────────────────────────────────────────
    Route::middleware(['auth:sanctum', 'role:admin,labo_director'])->group(function () {
        // Dashboard
        Route::get('/dashboard/stats',                 [DashboardController::class, 'stats']);
        Route::get('/dashboard/top-supervisors',       [DashboardController::class, 'topSupervisors']);
        Route::get('/dashboard/recent-interns',        [DashboardController::class, 'recentInterns']);
        Route::get('/dashboard/supervisions-per-year', [DashboardController::class, 'supervisionsPerYear2']);

        // Analytics
        Route::get('/analytics/stats',                 [LaboDirectorAnalyticsController::class, 'stats']);
        Route::get('/analytics/by-status',             [LaboDirectorAnalyticsController::class, 'byStatus']);
        Route::get('/analytics/by-type',             [LaboDirectorAnalyticsController::class, 'byType']);
        Route::get('/analytics/by-date-range',         [LaboDirectorAnalyticsController::class, 'byDateRange']);
        Route::get('/analytics/keywords',              [LaboDirectorAnalyticsController::class, 'keywords']); 
     });
      
    // ── Supervisor + Labo Director (researcher dashboard) ─────────────────
    Route::middleware(['auth:sanctum','role:supervisor,labo_director,admin,labo_assistant'])->group(function () {
        Route::get('/researcher/stats',                 [ResearcherDashboardController::class, 'stats']);
        Route::get('/researcher/supervisions',          [ResearcherDashboardController::class, 'supervisions']);
        Route::get('/researcher/supervisions-per-year', [ResearcherDashboardController::class, 'supervisionsPerYear']);
    });
