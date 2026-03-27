<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Contact\ContactController;
use App\Http\Controllers\Api\Experience\ExperienceController;
use App\Http\Controllers\Api\Project\ProjectController;
use App\Http\Controllers\Api\Skill\SkillController;


// Public
Route::post('register', [AuthController::class, 'register']);
Route::post('login',   [AuthController::class, 'login']);
Route::post('contact', [ContactController::class, 'store']);

Route::get('projects',           [ProjectController::class,    'index']);
Route::get('projects/{project}', [ProjectController::class,    'show']);
Route::get('skills',             [SkillController::class,      'index']);
Route::get('experiences',        [ExperienceController::class, 'index']);

// Protected — Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me',      [AuthController::class, 'me']);

    Route::apiResource('projects',    ProjectController::class)->except(['index', 'show']);
    Route::apiResource('skills',      SkillController::class)->except(['index']);
    Route::apiResource('experiences', ExperienceController::class)->except(['index']);
});
