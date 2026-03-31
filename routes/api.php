<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupervisorController;
use App\Http\Controllers\ResearchSupervisionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupervisionController;
use App\Http\Controllers\StudentController;


Route::get('/users',[UserController::class,'index']);
Route::get('/users/{id}',[UserController::class,'show']);
// thse last two need to be updated
Route::put('/users/{id}',[SupervisionController::class,'update']); // these last two apis must be updated 
Route::post('/users',[SupervisionController::class, 'store']);  //update this raho yban mkhalet 

Route::get('/projectsupervisions',[SupervisionController::class,'index']);
Route::get('/projectsupervisions/filter-options', [SupervisionController::class, 'filterOptions']); // returns the list of students and supervisors
Route::get('/projectsupervisions/{id}',[SupervisionController::class,'show']);
Route::put('/projectsupervisions/{id}',[SupervisionController::class,'update']);
Route::post('/projectsupervisions',[SupervisionController::class, 'store']);

Route::get('/researchsupervisions',[ResearchSupervisionController::class,'index']);
Route::get('/researchsupervisions/filter-options', [ResearchSupervisionController::class, 'filterOptions']); // returns the list of researchers and supervisors
Route::get('/researchsupervisions/{id}',[ResearchSupervisionController::class,'show']);
Route::put('/researchsupervisions/{id}',[ResearchSupervisionController::class,'update']);
Route::post('/researchsupervisions',[ResearchSupervisionController::class, 'store']);

Route::get('/students',[StudentController::class,'index']);
Route::put('/students/{student_id}',[StudentController::class,'update'])->where('student_id', '.*'); // allows slashes in the id
Route::post('/students',[StudentController::class, 'store']);

