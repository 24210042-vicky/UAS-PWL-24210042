@extends('layouts.app')

@section('title', 'Ubah Password & Profil')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card-premium shadow-sm">
            <div class="card-header-premium d-flex justify-content-between align-items-center">
                <h5 class="card-title-premium mb-0"><i class="bi bi-shield-lock me-2"></i>Keamanan Akun & Ubah Password</h5>
            </div>
            <div class="card-body-premium p-4">
                <div class="mb-4 text-center">
                    <div class="bg-primary text-white rounded-circle d-inline-flex justify-content-center align-items-center mb-2 shadow" style="width: 64px; height: 64px; font-size: 24px; font-weight: bold; background: linear-gradient(135deg, #0b497f 0%, #062a4d 100%);">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                    <h5 class="fw-bold mb-0 text-dark">{{ $user->name }}</h5>
                    <p class="text-muted small mb-1">{{ $user->email }}</p>
                    <span class="badge bg-warning text-dark text-uppercase px-3 py-1">{{ $user->role }}</span>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 bg-success text-white mb-4" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 bg-danger text-white mb-4" role="alert" style="border-radius: 12px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('profile.updatePassword') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Password Saat Ini</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock-fill text-muted"></i></span>
                            <input type="password" name="current_password" class="form-control form-control-custom" placeholder="Masukkan password lama Anda" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-key-fill text-muted"></i></span>
                            <input type="password" name="new_password" class="form-control form-control-custom" placeholder="Minimal 6 karakter" required minlength="6">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Konfirmasi Password Baru</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-check-circle-fill text-muted"></i></span>
                            <input type="password" name="new_password_confirmation" class="form-control form-control-custom" placeholder="Ketik ulang password baru" required minlength="6">
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary-custom py-2 fw-bold shadow-sm">
                            <i class="bi bi-save me-2"></i>Simpan Password Baru
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary py-2">
                            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
