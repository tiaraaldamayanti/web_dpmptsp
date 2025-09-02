@extends('layouts.admin')

@section('title', 'Edit Tautan - Admin')

@section('content')
<h2 class="mb-4">Edit Tautan</h2>

<form action="{{ route('admin.tautan.update', $tautan->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $tautan->judul) }}" required>
        @error('judul')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="file" class="form-label">File (Gambar)</label>
        <input type="file" name="file" id="file" class="form-control">
        @if($tautan->file)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $tautan->file) }}" alt="{{ $tautan->judul }}" width="120">
            </div>
        @endif
        @error('file')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="link" class="form-label">Link</label>
        <input type="url" name="link" id="link" class="form-control" value="{{ old('link', $tautan->link) }}" required>
        @error('link')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('admin.tautan.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection
