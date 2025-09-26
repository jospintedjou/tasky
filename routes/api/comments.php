<?php

use App\Http\Controllers\Api\CommentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Comment API Routes
|--------------------------------------------------------------------------
*/

// Comment APIs - All require authentication and api.log middleware
Route::middleware(['auth:sanctum', 'api.log'])->group(function () {
    Route::post('tasks/{task}/comments', [CommentController::class, 'store'])->name('api.tasks.comments.store');
});