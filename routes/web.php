<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\User\ArticleController as UserArticleController;

// ─── Public ───────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// ─── Authenticated (any role) ──────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

// ─── User ─────────────────────────────────────────────────
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {

    // Dashboard → shows articles directly
    Route::get('/dashboard', [UserArticleController::class, 'dashboard'])->name('dashboard');

    // Articles
    Route::resource('articles', UserArticleController::class)
         ->only(['index', 'create', 'store', 'show']);
});

// ─── Admin ────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Users CRUD
    Route::get('/users',             [AdminController::class, 'index'])  ->name('users.index');
    Route::get('/users/create',      [AdminController::class, 'create']) ->name('users.create');
    Route::post('/users',            [AdminController::class, 'store'])  ->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])   ->name('users.edit');
    Route::put('/users/{user}',      [AdminController::class, 'update']) ->name('users.update');
    Route::delete('/users/{user}',   [AdminController::class, 'destroy'])->name('users.destroy');

    // Articles
    Route::resource('articles', AdminArticleController::class)
         ->only(['index', 'show', 'edit', 'update']);

    Route::patch('/articles/{article}/approve', [AdminArticleController::class, 'approve'])
         ->name('articles.approve');
    Route::patch('/articles/{article}/reject', [AdminArticleController::class, 'reject'])
         ->name('articles.reject');
});
