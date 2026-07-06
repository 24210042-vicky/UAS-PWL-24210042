@extends('layouts.app')

@section('title', 'Data Jurusan')

@section('content')
@php
    $isAdmin = Auth::check() && strtolower(Auth::user()->role) === 'admin';
@endphp
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-dark mb-0">Data Jurusan</h3>
    @if($isAdmin)
    <a href="{{ action([App\Http\Controllers\JurusanController::class, 'create']) }}" class="btn btn-primary-custom shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jurusan
    </a>
    @endif
</div>

<div class="card-premium">
    <div class="table-responsive">
        <table class="table table-premium mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Jurusan</th>
                    <th>Nama Jurusan</th>
                    <th>Tanggal Dibuat</th>
                    @if($isAdmin)
                    <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($jurusan as $j)
                <tr>
                    <td>{{ $j->id }}</td>
                    <td class="fw-medium">{{ $j->Kode_Jurusan }}</td>
                    <td>{{ $j->Nama_Jurusan }}</td>
                    <td>{{ $j->created_at }}</td>
                    @if($isAdmin)
                    <td>
                        <div class="d-flex action-btns">
                            <a href="{{ action([App\Http\Controllers\JurusanController::class, 'edit'], $j->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ action([App\Http\Controllers\JurusanController::class, 'destroy'], $j->id) }}" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
                
                @if(count($jurusan) == 0)
                <tr>
                    <td colspan="{{ $isAdmin ? 5 : 4 }}" class="text-center py-4 text-muted">Belum ada data jurusan.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection