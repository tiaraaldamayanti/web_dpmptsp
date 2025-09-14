@extends('layouts.admin')

@section('title', 'Tambah Hero')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.header.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Tambah Hero
        </a>
    </div>

    <h4 class="mb-3">Tambah Hero</h4>

    <div class="card p-4">
        <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Input Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input type="text" name="judul" id="judul" 
                       class="form-control" value="{{ old('judul') }}" required>
            </div>

            {{-- Upload File --}}
            <div class="mb-3">
                <label for="file" class="form-label">Gambar</label>
                <input type="file" name="file" id="file" 
                       class="form-control" accept="image/*">
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.header.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
            </div>
        </form>
        @include('layouts.konfirmasi.tambah')
    </div>
</div>
@endsection
