@extends('layouts.admin')

@section('title', 'Tambah Tautan - Admin')

@section('content')
<h2 class="mb-4">Tambah Tautan</h2>

<form action="{{ route('admin.tautan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
        @error('judul')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">File (Gambar)</label>
        <input type="file" name="file" id="file" class="form-control">
        @error('file')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="link" class="form-label">Link</label>
        <input type="url" name="link" id="link" class="form-control" value="{{ old('link') }}" required>
        @error('link')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.tautan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
