@extends('layouts.admin')

@section('title', 'Tambah Sejarah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sejarah.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Sejarah
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Sejarah
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.sejarah.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" required>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        <input type="file" class="form-control" id="gambar" name="gambar">
      </div>

      <div class="mb-3">
        <label for="narasi" class="form-label">Isi Narasi Sejarah</label>
        <textarea class="form-control" id="narasi" name="narasi" rows="3" required></textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
