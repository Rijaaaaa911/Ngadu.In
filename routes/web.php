<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PortfolioController;

Route::get('/', [PengaduanController::class, 'index'])->name('home');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::view('/tentang', 'about')->name('about');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware('redirect.admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
        Route::post('/store', [PengaduanController::class, 'store'])->name('pengaduan.store');
    });
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/dashboard', '/admin/users')->name('dashboard');
    Route::get('/pengaduan', [AdminController::class, 'index'])->name('pengaduan.index');
    Route::get('/pengaduan/{id}', [AdminController::class, 'show'])->name('pengaduan.show');
    Route::get('/pengaduan/{id}/edit', [AdminController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{id}', [AdminController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{id}', [AdminController::class, 'destroy'])->name('pengaduan.destroy');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::put('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.updateRole');
});

