@extends('layouts.admin')

@section('title', 'Edit Tupoksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.tupoksi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Tupoksi
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-success text-white py-2">
    Form Edit Tupoksi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.tupoksi.update', $tupoksi->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" value="{{ $tupoksi->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" class="form-control" id="file" name="file">
        @if($tupoksi->file)
          <small>File saat ini: <a href="{{ asset('storage/' . $tupoksi->file) }}" target="_blank">Lihat</a></small>
        @endif
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Isi Narasi Tupoksi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $tupoksi->deskripsi }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.tupoksi.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
