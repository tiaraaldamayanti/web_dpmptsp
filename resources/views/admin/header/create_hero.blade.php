@extends('layouts.admin')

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
        {{-- Tampilkan error validasi --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label for="judul" class="form-label">Judul</label>
                <input 
                    type="text" 
                    name="judul" 
                    id="judul" 
                    class="form-control" 
                    value="{{ old('judul') }}" 
                    required>
            </div>

            <div class="mb-3">
                <label for="file" class="form-label">File (Gambar)</label>
                <input 
                    type="file" 
                    name="file" 
                    id="file" 
                    class="form-control" 
                    accept="image/*">
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.header.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
