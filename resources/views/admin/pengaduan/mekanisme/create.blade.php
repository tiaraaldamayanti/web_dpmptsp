@extends('layouts.admin')

@section('title', 'Tambah Mekanisme Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.pengaduan.mekanisme.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
        ← Kembali | Tambah Mekanisme Pengaduan
    </a>
</div>

<div class="card mx-auto form-card">
    <div class="card-header bg-primary text-white py-2">
        Form Tambah Mekanisme Pengaduan
    </div>
    <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
        <form action="{{ route('admin.pengaduan.mekanisme.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="file" class="form-label">Upload File / Foto</label>
                <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" required>
                <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF</small>
                @error('file')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
                <a href="{{ route('admin.pengaduan.mekanisme.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
        @include('layouts.konfirmasi.tambah')
    </div>
</div>

{{-- CSS konsisten dengan form agenda --}}
<style>
    .form-card {
        width: 100% !important;
        max-width: 440px !important; /* HP */
    }

    @media (min-width: 768px) {
        .form-card {
            max-width: 720px !important; /* Tablet */
        }
    }

    @media (min-width: 1200px) {
        .form-card {
            max-width: 1000px !important; /* Desktop */
        }
    }
</style>
@endsection
