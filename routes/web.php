<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecurityController;

Route::get('/', fn() => redirect('/login'));
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [SecurityController::class, 'index'])->name('dashboard');
    Route::post('/mahasiswa', [SecurityController::class, 'store'])->name('mahasiswa.store');
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/panel', [SecurityController::class, 'adminPanel'])->name('admin.panel');
        Route::delete('/mahasiswa/{id}', [SecurityController::class, 'destroy'])->name('mahasiswa.destroy');
    });
});