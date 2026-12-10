<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;

// ─── Public ───────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

// ─── Authenticated (any role) ──────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
});

// ─── User Dashboard ───────────────────────────────────────
Route::middleware(['auth', 'user'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('dashboard');
});

// ─── Admin ────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Users CRUD
    Route::get('/users',             [AdminController::class, 'index'])  ->name('users.index');
    Route::get('/users/create',      [AdminController::class, 'create']) ->name('users.create');
    Route::post('/users',            [AdminController::class, 'store'])  ->name('users.store');
    Route::get('/users/{user}/edit', [AdminController::class, 'edit'])   ->name('users.edit');
    Route::put('/users/{user}',      [AdminController::class, 'update']) ->name('users.update');
    Route::delete('/users/{user}',   [AdminController::class, 'destroy'])->name('users.destroy');

});
