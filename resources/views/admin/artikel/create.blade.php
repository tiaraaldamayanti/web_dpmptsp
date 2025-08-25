@extends('layouts.admin')

@section('title', 'Tambah Artikel')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.artikel.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Artikel
  </a>
</div>

<div class="card mx-auto" style="max-width: 640px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Artikel
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul Artikel</label>
        <input type="text" class="form-control" id="judul" name="judul" required>
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Artikel</label>
        <textarea class="form-control" id="isi" name="isi" rows="4" required></textarea>
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="gambar" class="form-label">Upload Gambar</label>
          <input type="file" class="form-control" id="gambar" name="gambar">
        </div>
        <div class="col-md-6">
          <label for="tanggal" class="form-label">Tanggal Artikel</label>
          <input type="date" class="form-control" id="tanggal" name="tanggal" required>
        </div>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-outline-primary">Simpan</button>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
