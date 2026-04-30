<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use App\Http\Controllers\ResearchSupervisionController;
use App\Http\Controllers\ResearcherController;
use App\Http\Controllers\ProjectSupervisionController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LandingPageController;

// Public routes
Route::post('/login', [AuthController::class, 'login']);

/* Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me',               [AuthController::class, 'me']);
    Route::put('/profile',          [AuthController::class, 'updateProfile']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::post('/logout',          [AuthController::class, 'logout']);
    Route::post('/logout-all',      [AuthController::class, 'logoutAll']);
    Route::delete('/account',       [AuthController::class, 'deleteAccount']); 
    });

Route::get('/landing-page/supervisions',[LandingPageController::class,'send_supervisions']);
Route::get('/landing-page/researchers',[LandingPageController::class,'send_supervisors']);
Route::get('/landing-page/numbers',[LandingPageController::class,'send_numbers']);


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

//? now let's work on the supervisors apis  
   Route::middleware(['auth:sanctum', 'role:supervisor'])->group(function () {

    // Project supervisions - only mine
    Route::get('/my/projectsupervisions',          [ProjectSupervisionController::class, 'myIndex']);
    Route::get('/my/projectsupervisions/{id}',     [ProjectSupervisionController::class, 'show'])->where('id', '.*');
    Route::put('/my/projectsupervisions/{id}',     [ProjectSupervisionController::class, 'update'])->where('id', '.*');
    Route::post('/my/projectsupervisions',         [ProjectSupervisionController::class, 'store']);

    // Research supervisions - only mine
    Route::get('/my/researchsupervisions',         [ResearchSupervisionController::class, 'myIndex']);
    Route::get('/my/researchsupervisions/{id}',    [ResearchSupervisionController::class, 'show'])->where('id', '.*');
    Route::put('/my/researchsupervisions/{id}',    [ResearchSupervisionController::class, 'update'])->where('id', '.*');
    Route::post('/my/researchsupervisions',        [ResearchSupervisionController::class, 'store']);

    // Filter options - same as admin (reuse existing methods)
    Route::get('/my/projectsupervisions-filter-options',  [ProjectSupervisionController::class, 'filterOptions']);
    Route::get('/my/researchsupervisions-filter-options', [ResearchSupervisionController::class, 'filterOptions']);
    Route::get('/my/getresearchers',                      [ProjectSupervisionController::class, 'sendResearchers']);
    Route::get('/my/getstudents',                         [ProjectSupervisionController::class, 'sendStudents']);
    Route::get('/my/getresearchers-phd',                  [ResearchSupervisionController::class, 'sendResearchersAndPhdStudents']);
});


 
