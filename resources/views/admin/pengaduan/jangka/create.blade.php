@extends('layouts.admin')

@section('title', 'Tambah Jangka Waktu Penyelesaian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengaduan.jangka.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Tambah Jangka Waktu Penyelesaian
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Jangka Waktu Penyelesaian
  </div>
  <div class="card-body">
    <form action="{{ route('admin.pengaduan.jangka.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="file" class="form-label">Upload Foto/File</label>
        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" required>
        @error('file')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.pengaduan.jangka.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
