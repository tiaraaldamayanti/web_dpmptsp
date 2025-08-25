@extends('layouts.admin')

@section('title', 'Edit Video')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.video.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Video
  </a>
</div>

<div class="card mx-auto" style="max-width: 640px; width: 100%;">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit Video
  </div>
  <div class="card-body" style="max-height: 67vh; overflow-y: auto;">
    <form action="{{ route('admin.video.update', $video->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul Video</label>
        <input type="text" class="form-control" id="judul" name="judul" 
               value="{{ old('judul', $video->judul) }}" required>
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $video->deskripsi) }}</textarea>
      </div>

      <div class="mb-3">
        <label for="link_youtube" class="form-label">Link YouTube</label>
        <input type="url" class="form-control" id="link_youtube" name="link_youtube" 
               value="{{ old('link_youtube', $video->link_youtube) }}" required>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-outline-warning">Perbarui</button>
        <a href="{{ route('admin.video.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
