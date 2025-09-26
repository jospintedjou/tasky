<?php

use App\Http\Controllers\Api\ProjectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Project API Routes
|--------------------------------------------------------------------------
*/

// Project APIs - All require authentication and api.log middleware
Route::middleware(['auth:sanctum', 'api.log'])->group(function () {
    Route::get('projects', [ProjectController::class, 'index'])->name('api.projects.index');
    Route::get('projects/{project}', [ProjectController::class, 'show'])->name('api.projects.show');
    Route::post('projects', [ProjectController::class, 'store'])->middleware('role:admin')->name('api.projects.store');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->middleware('role:admin')->name('api.projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->middleware('role:admin')->name('api.projects.destroy');
});