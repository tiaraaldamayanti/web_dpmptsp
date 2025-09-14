@extends('layouts.admin')

@section('title', 'Edit Tautan - Admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.tautan.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Edit Tautan
        </a>
    </div>

    <h4 class="mb-3 text-start">Edit Tautan</h4>

    {{-- Alert sukses / error --}}
    <div id="alertContainer" class="mb-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @elseif(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <div class="card p-4 shadow-sm">
        <form action="{{ route('admin.tautan.update', $tautan->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" class="form-control" 
                       value="{{ old('judul', $tautan->judul) }}" required>
                @error('judul')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- File --}}
            <div class="mb-3">
                <label for="file" class="form-label">File (Gambar)</label>
                <input type="file" name="file" id="file" class="form-control" accept="image/*">
                @if($tautan->file)
                    <div class="mt-2">
                        <img src="{{ asset('storage/' . $tautan->file) }}" 
                             alt="{{ $tautan->judul }}" width="120">
                    </div>
                @endif
                @error('file')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Link --}}
            <div class="mb-3">
                <label for="link" class="form-label">Link</label>
                <input type="url" name="link" id="link" class="form-control" 
                       value="{{ old('link', $tautan->link) }}" required>
                @error('link')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            {{-- Tombol aksi --}}
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.tautan.index') }}" class="btn btn-outline-secondary">
                    Batal
                </a>
                <button type="submit" class="btn btn-warning btn-edit">Update</button>
            </div>
        </form>
        @include('layouts.konfirmasi.edit')
    </div>
</div>

{{-- Style --}}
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
