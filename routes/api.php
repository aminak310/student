<?php

use App\Http\Controllers\Api\AdminArticleApiController;
use App\Http\Controllers\Api\AdminUserApiController;
use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\AuthApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);
Route::get('/articles/published', [ArticleApiController::class, 'published']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::middleware('api.user')->group(function () {
        Route::get('/articles', [ArticleApiController::class, 'index']);
        Route::post('/articles', [ArticleApiController::class, 'store']);
        Route::get('/articles/{article}', [ArticleApiController::class, 'show']);
        Route::put('/articles/{article}', [ArticleApiController::class, 'update']);
        Route::patch('/articles/{article}', [ArticleApiController::class, 'update']);
        Route::delete('/articles/{article}', [ArticleApiController::class, 'destroy']);
        Route::patch('/articles/{article}/submit', [ArticleApiController::class, 'submit']);
    });

    Route::middleware('api.admin')->prefix('admin')->group(function () {
        Route::get('/articles', [AdminArticleApiController::class, 'index']);
        Route::get('/articles/pending', [AdminArticleApiController::class, 'pending']);
        Route::get('/articles/approved', [AdminArticleApiController::class, 'approved']);
        Route::get('/articles/rejected', [AdminArticleApiController::class, 'rejected']);
        Route::patch('/articles/{article}/approve', [AdminArticleApiController::class, 'approve']);
        Route::patch('/articles/{article}/reject', [AdminArticleApiController::class, 'reject']);

        Route::get('/users', [AdminUserApiController::class, 'index']);
        Route::post('/users', [AdminUserApiController::class, 'store']);
        Route::get('/users/{user}', [AdminUserApiController::class, 'show']);
        Route::put('/users/{user}', [AdminUserApiController::class, 'update']);
        Route::patch('/users/{user}', [AdminUserApiController::class, 'update']);
        Route::delete('/users/{user}', [AdminUserApiController::class, 'destroy']);
    });
});
