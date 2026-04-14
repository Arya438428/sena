<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaAdminController;
use App\Http\Controllers\MuseumAdminController;
use App\Http\Controllers\AdminBerandaController;
use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\KunjunganAdminController;
use Illuminate\Support\Facades\Route;

// Public Routes - Tidak perlu login
Route::get('/', function () {
    return redirect('/beranda');
})->name('home');

Route::get('/beranda', function () {
    $contents = \App\Models\BerandaContent::orderBy('order')->get();
    return view('beranda', compact('contents'));
})->name('beranda');

Route::get('/museum', function () {
    $contents = \App\Models\MuseumContent::orderBy('order')->get();
    return view('museum', compact('contents'));
})->name('museum');

Route::get('/guidemap', function () {
    return view('guidemap');
})->name('guidemap');

Route::get('/reservation', function () {
    return view('reservation');
})->name('reservation');

Route::get('/kunjungan', [KunjunganController::class, 'index'])->name('kunjungan');
Route::post('/kunjungan', [KunjunganController::class, 'store'])->name('kunjungan.store');
Route::get('/struk/{id}', [KunjunganController::class, 'struk'])->name('kunjungan.struk');

// Auth Routes - Login & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes - Harus Login (Protected by Auth Middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminBerandaController::class, 'index'])->name('beranda.index');
    Route::get('/beranda', [AdminBerandaController::class, 'index'])->name('beranda.index');
    
    // Kelola Beranda Content
    Route::get('/beranda/kelola', [BerandaAdminController::class, 'index'])->name('beranda-kelola.index');
    Route::get('/beranda/kelola/create', [BerandaAdminController::class, 'create'])->name('beranda-kelola.create');
    Route::post('/beranda/kelola', [BerandaAdminController::class, 'store'])->name('beranda-kelola.store');
    Route::get('/beranda/kelola/{id}/edit', [BerandaAdminController::class, 'edit'])->name('beranda-kelola.edit');
    Route::put('/beranda/kelola/{id}', [BerandaAdminController::class, 'update'])->name('beranda-kelola.update');
    Route::delete('/beranda/kelola/{id}', [BerandaAdminController::class, 'destroy'])->name('beranda-kelola.destroy');
    
    // Kelola Museum
    Route::get('/museum', [MuseumAdminController::class, 'index'])->name('museum.index');
    Route::get('/museum/create', [MuseumAdminController::class, 'create'])->name('museum.create');
    Route::post('/museum', [MuseumAdminController::class, 'store'])->name('museum.store');
    Route::get('/museum/{id}/edit', [MuseumAdminController::class, 'edit'])->name('museum.edit');
    Route::put('/museum/{id}', [MuseumAdminController::class, 'update'])->name('museum.update');
    Route::delete('/museum/{id}', [MuseumAdminController::class, 'destroy'])->name('museum.destroy');
    
    // Kelola Kunjungan
    Route::resource('kunjungan', KunjunganAdminController::class);
    Route::patch('kunjungan/{id}/status', [KunjunganAdminController::class, 'updateStatus'])->name('kunjungan.updateStatus');
});