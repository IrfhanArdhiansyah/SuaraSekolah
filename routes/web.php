<?php

use Illuminate\Support\Facades\Route;
use App\Models\Aspirasi;
use App\Models\User;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AdminAspirasiController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('home');
});

Route::get('/home', function () {
    $statusCounts = Aspirasi::query()
        ->selectRaw('status, COUNT(*) as total')
        ->groupBy('status')
        ->pluck('total', 'status');
    $totalAspirasi = (int) $statusCounts->sum();
    $completedAspirasi = (int) $statusCounts->get('Selesai', 0);

    return view('home', [
        'publicAspirasis' => Aspirasi::with('kategori')->latest()->take(4)->get(),
        'homeStats' => [
            'total' => $totalAspirasi,
            'completed' => $completedAspirasi,
            'inProgress' => (int) $statusCounts->get('Diproses', 0),
            'completionRate' => $totalAspirasi === 0 ? 0 : (int) round(($completedAspirasi / $totalAspirasi) * 100),
            'students' => User::where('role', 'user')->count(),
        ],
    ]);
})->name('home');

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

Route::get('/kirim-aspirasi', function () {
    return view('kirim-aspirasi');
})->name('kirim-aspirasi');

Route::get('/aspirasi-saya', [AspirasiController::class, 'index'])->name('aspirasi-saya');
Route::post('/aspirasi', [AspirasiController::class, 'store'])->name('aspirasi.store');
Route::get('/aspirasi-saya/{slug}', [AspirasiController::class, 'show'])->name('aspirasi-saya.show');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi');
Route::post('/notifikasi/baca-semua', [NotifikasiController::class, 'markAllRead'])->name('notifikasi.read-all');
Route::post('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'markAsRead'])->name('notifikasi.read');

Route::post('/logout', [UserController::class, 'logout'])->name('logout');

});

Route::middleware(['IsLoggedIn', 'IsAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminAspirasiController::class, 'index'])->name('dashboard');
    Route::patch('/aspirasi/{aspirasi}', [AdminAspirasiController::class, 'update'])->name('aspirasi.update');
});










