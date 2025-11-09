<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FinanceController;

// Redirect root ke /app/home
Route::get('/', fn () => redirect()->route('app.home'));

// Auth (tanpa middleware)
Route::prefix('auth')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
    Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});

// App (butuh login)
Route::prefix('app')->middleware('check.auth')->group(function () {
    // GANTI: /app/home langsung redirect ke finansial
    Route::get('/home', fn () => redirect()->route('app.finances.index'))->name('app.home');

    // Todo (tetap bisa diakses)
    Route::get('/todos/{todo_id}', [HomeController::class, 'todoDetail'])->name('app.todos.detail');

    // Finances
    Route::prefix('finances')->group(function () {
        Route::get('/', [FinanceController::class, 'index'])->name('app.finances.index');
        Route::get('/stats', [FinanceController::class, 'stats'])->name('app.finances.stats');
        Route::get('/{transaction_id}', [FinanceController::class, 'detail'])->name('app.finances.detail');
    });
});
