@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row align-items-center mb-5">
    <div class="col-lg-6">
        <h1 class="display-5 fw-bold text-dark mb-3">Selamat Datang di SIAKAD</h1>
        <p class="lead text-muted mb-4">Sistem Informasi Akademik terpadu untuk kemudahan pengelolaan data kampus Anda.</p>
        
        @if (!Auth::check())
            <a href="{{ route('login') }}" class="btn btn-primary-custom btn-lg px-4 rounded-pill shadow-sm">
                <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
            </a>
        @else
            <div class="d-inline-flex align-items-center bg-white rounded-pill px-4 py-2 shadow-sm border border-light">
                <i class="bi bi-person-check-fill text-success fs-4 me-2"></i>
                <span class="fs-5 fw-medium">Halo, {{ Auth::user()->name }}!</span>
                <span class="badge bg-primary ms-3 text-uppercase px-3 py-1 rounded-pill">{{ Auth::user()->role }}</span>
            </div>
        @endif
    </div>
    <div class="col-lg-6 d-none d-lg-block text-center">
        <!-- Dashboard Illustration placeholder -->
        <div style="background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%); border-radius: 50%; width: 380px; height: 380px; margin: 0 auto; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 40px rgba(0,0,0,0.05);">
            <i class="bi bi-mortarboard-fill text-primary" style="font-size: 9rem; opacity: 0.8;"></i>
        </div>
    </div>
</div>

@if (Auth::check())
    @php
        $role = strtolower(Auth::user()->role);
    @endphp

    @if ($role === 'admin')
        <!-- MENU KHUSUS ADMINISTRATOR -->
        <div class="d-flex align-items-center mb-3">
            <h4 class="fw-bold text-dark mb-0"><i class="bi bi-gear-fill me-2 text-primary"></i>Modul Administrator</h4>
        </div>
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover" style="border-top: 4px solid #0b497f;">
                    <div class="mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex p-3">
                            <i class="bi bi-person-video3 text-primary fs-2"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Data Dosen</h5>
                    <p class="text-muted small mb-4">Kelola master data tenaga pengajar</p>
                    <a href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4">Kelola</a>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover" style="border-top: 4px solid #198754;">
                    <div class="mb-3">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex p-3">
                            <i class="bi bi-people text-success fs-2"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Data Mahasiswa</h5>
                    <p class="text-muted small mb-4">Kelola master data mahasiswa aktif</p>
                    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}" class="btn btn-outline-success btn-sm rounded-pill px-4">Kelola</a>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover" style="border-top: 4px solid #ffc107;">
                    <div class="mb-3">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex p-3">
                            <i class="bi bi-building text-warning fs-2"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Data Jurusan</h5>
                    <p class="text-muted small mb-4">Pengaturan program studi kampus</p>
                    <a href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}" class="btn btn-outline-warning btn-sm rounded-pill px-4">Kelola</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card-premium h-100 text-center p-4 transition-hover" style="border-top: 4px solid #6f42c1;">
                    <div class="mb-3">
                        <div class="bg-purple bg-opacity-10 rounded-circle d-inline-flex p-3" style="background-color: rgba(111, 66, 193, 0.1);">
                            <i class="bi bi-book fs-2" style="color: #6f42c1;"></i>
                        </div>
                    </div>
                    <h5 class="fw-bold">Mata Kuliah</h5>
                    <p class="text-muted small mb-4">Daftar mata kuliah berjalan</p>
                    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}" class="btn btn-outline-primary btn-sm rounded-pill px-4" style="color: #6f42c1; border-color: #6f42c1;">Kelola</a>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-premium p-4 h-100" style="border-left: 4px solid #0dcaf0;">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded p-3 me-3">
                            <i class="bi bi-journal-bookmark-fill text-info fs-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Jadwal Kelas</h5>
                            <p class="text-muted mb-2 small">Lihat dan atur jadwal & kuota perkuliahan</p>
                            <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="text-info text-decoration-none fw-bold small">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-premium p-4 h-100" style="border-left: 4px solid #fd7e14;">
                    <div class="d-flex align-items-center">
                        <div class="bg-orange bg-opacity-10 rounded p-3 me-3" style="background-color: rgba(253, 126, 20, 0.1);">
                            <i class="bi bi-file-earmark-text fs-3" style="color: #fd7e14;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Kartu Rencana Studi</h5>
                            <p class="text-muted mb-2 small">Pantau seluruh KRS & cetak laporan</p>
                            <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="text-decoration-none fw-bold small" style="color: #fd7e14;">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card-premium p-4 h-100" style="border-left: 4px solid #20c997;">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded p-3 me-3" style="background-color: rgba(32, 201, 151, 0.1);">
                            <i class="bi bi-shield-lock fs-3" style="color: #20c997;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Akun Pengguna</h5>
                            <p class="text-muted mb-2 small">Kelola login & password pengguna</p>
                            <a href="{{ route('user.index') }}" class="text-decoration-none fw-bold small" style="color: #20c997;">Masuk ke Modul <i class="bi bi-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif ($role === 'dosen')
        <!-- MENU KHUSUS DOSEN PA -->
        <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); color: #0369a1;">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill fs-3 me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Portal Dosen Pembimbing Akademik (PA)</h6>
                    <p class="mb-0 small">Anda dapat memeriksa, menyetujui, atau menolak pengajuan Kartu Rencana Studi (KRS) dari mahasiswa bimbingan, serta melihat seluruh master data akademik secara Read-Only.</p>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover" style="border-left: 5px solid #fd7e14;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="rounded p-3 me-3" style="background-color: rgba(253, 126, 20, 0.1);">
                                <i class="bi bi-check2-square fs-1" style="color: #fd7e14;"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1">Persetujuan KRS</h4>
                                <p class="text-muted mb-0">Periksa dan validasi KRS mahasiswa bimbingan</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-outline-warning fw-bold px-4 rounded-pill" style="color: #fd7e14; border-color: #fd7e14;">
                            Buka <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card-premium p-4 h-100 transition-hover" style="border-left: 5px solid #0b497f;">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded p-3 me-3">
                                <i class="bi bi-calendar-event fs-1 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1">Jadwal Perkuliahan</h4>
                                <p class="text-muted mb-0">Lihat jadwal mengajar & seluruh kelas kampus</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-outline-primary fw-bold px-4 rounded-pill">
                            Lihat <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-premium p-4 shadow-sm" style="border-top: 4px solid #17a2b8;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-database-check me-2 text-info"></i>Master Data Akademik (Read-Only)</h5>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-person-video3 me-1"></i> Data Dosen</a>
                    <a href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-people me-1"></i> Data Mahasiswa</a>
                    <a href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-building me-1"></i> Data Jurusan</a>
                    <a href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-book me-1"></i> Mata Kuliah</a>
                </div>
            </div>
        </div>

    @elseif ($role === 'mahasiswa')
        <!-- MENU KHUSUS MAHASISWA -->
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 12px; background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%); color: #15803d;">
            <div class="d-flex align-items-center">
                <i class="bi bi-mortarboard-fill fs-3 me-3"></i>
                <div>
                    <h6 class="fw-bold mb-1">Portal Akademik Mahasiswa</h6>
                    <p class="mb-0 small">Silakan lakukan pengisian Kartu Rencana Studi (KRS) pada masa pengajuan, atau pantau status persetujuan dari Dosen PA Anda.</p>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-12">
                <div class="card-premium p-4 h-100 transition-hover" style="border-left: 5px solid #198754;">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 rounded p-3 me-3">
                                <i class="bi bi-file-earmark-plus-fill fs-1 text-success"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-1">Pengajuan & Riwayat KRS</h4>
                                <p class="text-muted mb-0">Isi rencana studi & lihat jadwal kelas yang disetujui oleh Dosen Pembimbing Akademik</p>
                            </div>
                        </div>
                        <a href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}" class="btn btn-success fw-bold px-4 py-2 rounded-pill shadow-sm">
                            Masuk ke Modul KRS <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .transition-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .transition-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
    </style>
@endif

@endsection