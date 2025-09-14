@extends('layouts.admin')

@section('title', 'Tambah Tautan - Admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.tautan.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Tambah Tautan
        </a>
    </div>

    <h4 class="mb-3">Tambah Tautan</h4>

    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.tautan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
                @error('judul')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- File --}}
            <div class="mb-3">
                <label for="file" class="form-label">File (Gambar)</label>
                <input type="file" name="file" id="file" class="form-control" accept="image/*">
                @error('file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Link --}}
            <div class="mb-3">
                <label for="link" class="form-label">Link</label>
                <input type="url" name="link" id="link" class="form-control" value="{{ old('link') }}" required>
                @error('link')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol aksi --}}
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tautan.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
            </div>
        </form>
        @include('layouts.konfirmasi.tambah')
    </div>
</div>

<style>
.btn-outline-secondary:hover {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

.btn-primary {
    background-color: #235284;
    border-color: #235284;
}

.btn-primary:hover {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.card.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
</style>
@endsection
