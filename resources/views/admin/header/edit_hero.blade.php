@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.header.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Edit Hero
        </a>
    </div>

    <h4 class="mb-3">Edit Hero</h4>

    <div class="card p-4">
        <form action="{{ route('admin.hero.update', $hero->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul Hero</label>
                <input type="text" name="judul" id="judul" 
                       class="form-control @error('judul') is-invalid @enderror" 
                       value="{{ old('judul', $hero->judul) }}" required>
                @error('judul')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Upload Gambar --}}
            <div class="mb-3">
                <label for="file" class="form-label">Gambar Hero</label>
                <input type="file" name="file" id="file" 
                       class="form-control @error('file') is-invalid @enderror">
                @error('file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- Preview gambar jika ada --}}
                @if($hero->file)
                    <div class="mt-3">
                        <img src="{{ asset('storage/'.$hero->file) }}" 
                             alt="Hero Image" 
                             class="img-fluid rounded" style="max-height: 200px;">
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.header.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-warning btn-edit">Update</button>
            </div>
        </form>
        @include('layouts.konfirmasi.edit')
    </div>
</div>
@endsection
