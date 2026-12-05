<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminAspirasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PenilaianAspirasiController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['IsGuest'])->group(function() {
    Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [UserController::class, 'register'])->name('register.store');

Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.store');
});

Route::middleware(['IsLoggedIn'])->group(function() {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

Route::get('/profil', function () {
    return view('profil');
})->name('profil');
Route::patch('/profil', [UserController::class, 'updateProfile'])->name('profil.update');

Route::get('/kirim-aspirasi', [AspirasiController::class, 'create'])->name('kirim-aspirasi');

Route::get('/aspirasi-saya', [AspirasiController::class, 'index'])->name('aspirasi-saya');
Route::get('/aspirasi-saya/export-pdf', [AspirasiController::class, 'exportPdf'])->name('aspirasi-saya.export-pdf');
Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
Route::patch('/aspirasi/{aspirasi}', [AspirasiController::class, 'update'])->name('aspirasi.update');
Route::delete('/aspirasi/{aspirasi}', [AspirasiController::class, 'destroy'])->name('aspirasi.destroy');
Route::get('/aspirasi/{aspirasi}/pdf', [AspirasiController::class, 'exportSinglePdf'])->name('aspirasi.pdf');
Route::post('/aspirasi/{aspirasi}/penilaian', [PenilaianAspirasiController::class, 'store'])->name('aspirasi.penilaian.store');
Route::get('/aspirasi-saya/{slug}', [AspirasiController::class, 'show'])->name('aspirasi-saya.show');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

});

Route::middleware(['IsLoggedIn', 'IsAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminAspirasiController::class, 'index'])->name('dashboard');
    Route::get('/aspirasi/export-pdf', [AdminAspirasiController::class, 'exportPdf'])->name('aspirasi.export-pdf');
    Route::post('/aspirasi/export-pdf/selected', [AdminAspirasiController::class, 'exportSelectedPdf'])->name('aspirasi.export-selected-pdf');
    Route::get('/aspirasi/{aspirasi}/pdf', [AdminAspirasiController::class, 'exportSinglePdf'])->name('aspirasi.pdf');
    Route::patch('/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'update'])->name('aspirasi.update');
    Route::delete('/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'destroy'])->name('aspirasi.destroy');

    Route::get('/kategori', [AdminAspirasiController::class, 'kategoriIndex'])->name('kategori.index');
    Route::post('/kategori', [AdminAspirasiController::class, 'kategoriStore'])->name('kategori.store');
    Route::patch('/kategori/{kategori}', [AdminAspirasiController::class, 'kategoriUpdate'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [AdminAspirasiController::class, 'kategoriDestroy'])->name('kategori.destroy');

    Route::get('/pengguna', [AdminAspirasiController::class, 'penggunaIndex'])->name('pengguna.index');
    Route::patch('/pengguna/{user}/role', [AdminAspirasiController::class, 'penggunaUpdateRole'])->name('pengguna.role');
    Route::delete('/pengguna/{user}', [AdminAspirasiController::class, 'penggunaDestroy'])->name('pengguna.destroy');

    Route::get('/unit-penanganan', [AdminAspirasiController::class, 'unitIndex'])->name('unit.index');
    Route::post('/unit-penanganan', [AdminAspirasiController::class, 'unitStore'])->name('unit.store');
    Route::patch('/unit-penanganan/{unit}', [AdminAspirasiController::class, 'unitUpdate'])->name('unit.update');
    Route::delete('/unit-penanganan/{unit}', [AdminAspirasiController::class, 'unitDestroy'])->name('unit.destroy');
});










