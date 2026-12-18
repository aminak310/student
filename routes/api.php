<?php

use App\Http\Controllers\Api\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Api\Admin\UserController as AdminUserController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\User\ArticleController as UserArticleController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/articles/published', [UserArticleController::class, 'published']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('api.user')->group(function () {
        Route::get('/articles', [UserArticleController::class, 'index']);
        Route::post('/articles', [UserArticleController::class, 'store']);
        Route::get('/articles/{article}', [UserArticleController::class, 'show']);
        Route::put('/articles/{article}', [UserArticleController::class, 'update']);
        Route::patch('/articles/{article}', [UserArticleController::class, 'update']);
        Route::delete('/articles/{article}', [UserArticleController::class, 'destroy']);
        Route::patch('/articles/{article}/submit', [UserArticleController::class, 'submit']);
    });

    Route::middleware('api.admin')->prefix('admin')->group(function () {
        Route::get('/articles', [AdminArticleController::class, 'index']);
        Route::get('/articles/pending', [AdminArticleController::class, 'pending']);
        Route::get('/articles/approved', [AdminArticleController::class, 'approved']);
        Route::get('/articles/rejected', [AdminArticleController::class, 'rejected']);
        Route::patch('/articles/{article}/approve', [AdminArticleController::class, 'approve']);
        Route::patch('/articles/{article}/reject', [AdminArticleController::class, 'reject']);

        Route::get('/users', [AdminUserController::class, 'index']);
        Route::post('/users', [AdminUserController::class, 'store']);
        Route::get('/users/{user}', [AdminUserController::class, 'show']);
        Route::put('/users/{user}', [AdminUserController::class, 'update']);
        Route::patch('/users/{user}', [AdminUserController::class, 'update']);
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);
    });
});
