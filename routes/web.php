<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\PenelitianController;
use App\Http\Controllers\PengabdianController;
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// --- Public Routes (No Login Required) ---
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/dosen/{dosen}', [PublicController::class, 'show'])->name('public.dosen.show');

// --- Guest Routes (Login Form) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// --- Authenticated Shared Routes ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// --- Super Admin Routes ---
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/activities', [\App\Http\Controllers\Admin\ActivityController::class, 'index'])->name('activities.index');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::resource('program-studi', \App\Http\Controllers\Admin\ProgramStudiController::class);
    Route::resource('dosen', \App\Http\Controllers\Admin\DosenController::class);
    Route::resource('penelitian', \App\Http\Controllers\Admin\PenelitianController::class);
    Route::resource('pengabdian', \App\Http\Controllers\Admin\PengabdianController::class);
});

// --- Authenticated Dosen Routes ---
Route::middleware(['auth', 'role:dosen'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    
    // Profile Management
    Route::get('/profile', [ProfilController::class, 'index'])->name('profile');
    Route::post('/profile', [ProfilController::class, 'update'])->name('profile.update');

    // Research CRUD
    Route::resource('penelitian', PenelitianController::class)->except(['show']);

    // Community Service CRUD
    Route::resource('pengabdian', PengabdianController::class)->except(['show']);
});
