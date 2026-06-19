<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GroupProfileController;
use App\Http\Controllers\AnggotaController;

// Public Routes
Route::get('/', function () {
    $totalAnggota = \App\Models\Anggota::count();
    $dataTim = \App\Models\Anggota::all();
    try {
        \DB::connection()->getPdo();
        $dbStatus = 'Connected';
        $dbBadge = 'success';
    } catch (\Exception $e) {
        $dbStatus = 'Disconnected';
        $dbBadge = 'danger';
    }
    $serverName = env('APP_SERVER_NAME', 'CloudWorkspace-Portal-Node-01');
    $serverIp = request()->server('SERVER_ADDR') ?? '127.0.0.1';
    return view('landing', compact('totalAnggota', 'dbStatus', 'dbBadge', 'serverName', 'serverIp', 'dataTim'));
})->name('landing');
Route::get('/group-profile', [GroupProfileController::class, 'index'])->name('profile');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Admin Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/monitoring', [DashboardController::class, 'monitoring'])->name('monitoring');
    
    // 1. Ubah {id} menjadi {anggota} agar sinkron dengan Controller
    Route::get('/dashboard/anggota/{anggota}/delete', [AnggotaController::class, 'destroy'])->name('anggota.delete');

    // 2. Ubah 'id' menjadi 'anggota' untuk mencegah error "anggotum" TAPI tetap mendukung Controller kamu
    Route::resource('/dashboard/anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota'
    ]);
});
