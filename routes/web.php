<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KRSController;
use App\Http\Controllers\KRSDetailController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function(){
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'user' => Auth::user(),
        ]);
    })->name('dashboard');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    Route::middleware('role:admin,dosen')->group(function () {
        Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('/kelas/{kelas}', [KelasController::class, 'show'])->name('kelas.show');
        Route::get('/matakuliah', [MataKuliahController::class, 'index'])->name('matakuliah.index');
        Route::get('/matakuliah/{matakuliah}', [MataKuliahController::class, 'show'])->name('matakuliah.show');
        Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
        Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
        Route::get('/dosen/{dosen}', [DosenController::class, 'show'])->name('dosen.show');
        Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
        Route::get('/jurusan/{jurusan}', [JurusanController::class, 'show'])->name('jurusan.show');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('/mahasiswa', MahasiswaController::class)->except(['index', 'show']);
        Route::resource('/dosen', DosenController::class)->except(['index', 'show']);
        Route::resource('/matakuliah', MataKuliahController::class)->except(['index', 'show']);
        Route::resource('/jurusan', JurusanController::class)->except(['index', 'show']);
        Route::resource('/kelas', KelasController::class)->except(['index', 'show']);
        Route::resource('/user', UserController::class);
    });

    Route::resource('/krs', KRSController::class);
    Route::post('/krs-detail', [KRSDetailController::class, 'store'])->name('krs-detail.store');
    Route::delete('/krs-detail/{id}', [KRSDetailController::class, 'destroy'])->name('krs-detail.destroy');
    
    Route::middleware('role:admin,dosen')->group(function () {
        Route::patch('/krs/{id}/status', [KRSController::class, 'updateStatus'])->name('krs.updateStatus');
        Route::patch('/krs-detail/{id}/status', [KRSDetailController::class, 'updateStatus'])->name('krs-detail.updateStatus');
    });

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'registerView']);
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});