@extends('layouts.admin')

@section('title', 'Tambah Galeri')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.galeri.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Galeri
  </a>
</div>

<div class="card mx-auto" style="max-width: 640px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Galeri
  </div>
  <div class="card-body" style="max-height: 67vh; overflow-y: auto;">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul Galeri</label>
        <input type="text" class="form-control" id="judul" name="judul" required>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" required>
      </div>

      <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto</label>
        <input type="file" class="form-control" id="foto" name="foto" required>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-outline-primary">Simpan</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
