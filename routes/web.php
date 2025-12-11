<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\ManageDosenController;
use App\Http\Controllers\ManageRespondenController;

Route::get('/', function () {
    return view('welcome');
});

// superadmin
// Route::get('/superadmin/dashboard', function () {
//     return view('superadmin.dashboard');
// });

// Route::get('/superadmin/monitoring', function () {
//     return view('superadmin.monitoring');
// });

// Dosen
// Route::get('/dosen/dashboard', function () {
//     return view('dosen.dashboard');
// });

// Route::get('/dosen/monitoring', function () {
//     return view('dosen.monitoring');
// });

// Route::get('/dosen/create', function () {
//     return view('dosen.create_responden');
// });

// Route::get('/dosen/monitoring', function () {
//     return view('dosen.edit_responden');
// });

// Route::get('/dosen/responden', function () {
//     return view('dosen.responden');
// });

// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// AUTH
Route::get('/login', [AuthController::class,'showLogin'])->name('login');
Route::post('/login', [AuthController::class,'login'])->name('login');
Route::post('/logout', [AuthController::class,'logout'])->name('logout');

// SUPERADMIN
Route::middleware(['role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function() {

    Route::get('/dashboard', [SuperAdminController::class,'dashboard'])->name('dashboard');
    Route::get('/monitoring', [SuperAdminController::class,'monitoring'])->name('monitoring');

    // API dropdown (AJAX)
    Route::get('/get-responden/{dosenId}', [SuperAdminController::class, 'getResponden']);
    Route::get('/get-monitoring/{respondenId}', [SuperAdminController::class, 'getMonitoring']);
    Route::get('/get-monitoring-by-dosen/{dosenId}', [SuperAdminController::class, 'getMonitoringByDosen']);
    Route::get('/get-monitoring-filtered', [SuperAdminController::class, 'getMonitoringFiltered']);
    Route::get('/get-monitoring-chunk', [SuperAdminController::class, 'getMonitoringChunk']);

    // CRUD Dosen
    Route::get('/dosen', [ManageDosenController::class,'index'])->name('dosen.index');
    Route::get('/dosen/create', [ManageDosenController::class,'create'])->name('dosen.create');
    Route::post('/dosen', [ManageDosenController::class,'store'])->name('dosen.store');
    Route::get('/dosen/{id}/edit', [ManageDosenController::class,'edit'])->name('dosen.edit');
    Route::put('/dosen/{id}', [ManageDosenController::class,'update'])->name('dosen.update');
    Route::delete('/dosen/{id}', [ManageDosenController::class,'destroy'])->name('dosen.destroy');
});

// DOSEN
Route::middleware(['role:dosen'])->prefix('dosen')->name('dosen.')->group(function() {

    // Dashboard
    Route::get('/dashboard', [DosenController::class,'dashboard'])->name('dashboard');
    Route::get('/chart-data/responden/{id}', [DosenController::class,'getChartData'])->name('chart.data');

    // CRUD Responden
    Route::get('/responden', [ManageRespondenController::class,'index'])->name('responden.index');
    Route::get('/responden/create', [ManageRespondenController::class,'create'])->name('responden.create');
    Route::post('/responden', [ManageRespondenController::class,'store'])->name('responden.store');
    Route::get('/responden/{id}/edit', [ManageRespondenController::class,'edit'])->name('responden.edit');
    Route::put('/responden/{id}', [ManageRespondenController::class,'update'])->name('responden.update');
    Route::delete('/responden/{id}', [ManageRespondenController::class,'destroy'])->name('responden.destroy');

    // Monitoring
    Route::get('/monitoring', [DosenController::class,'monitoring'])->name('monitoring');
});
