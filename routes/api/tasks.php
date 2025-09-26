<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Task API Routes
|--------------------------------------------------------------------------
*/

// Task APIs - All require authentication and api.log middleware
Route::middleware(['auth:sanctum', 'api.log'])->group(function () {
    Route::get('projects/{project}/tasks', [TaskController::class, 'getProjectTasks'])->name('api.projects.tasks.index');
    Route::get('tasks/{task}', [TaskController::class, 'show'])->name('api.tasks.show');
    Route::post('projects/{project}/tasks', [TaskController::class, 'store'])->middleware('role:manager')->name('api.projects.tasks.store');
    Route::put('tasks/{task}', [TaskController::class, 'update'])->name('api.tasks.update'); // manager/assigned user only - handled in controller
    Route::delete('tasks/{task}', [TaskController::class, 'destroy'])->middleware('role:manager')->name('api.tasks.destroy');
});