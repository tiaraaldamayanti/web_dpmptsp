@extends('layouts.admin')

@section('title', 'Tambah Lokasi Peta Investasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.peta_investasi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Lokasi
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Lokasi Investasi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.peta_investasi.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label for="nama" class="form-label">Nama Lokasi</label>
        <input type="text" class="form-control" id="nama" name="nama" required>
      </div>

      <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <input type="text" class="form-control" id="kategori" name="kategori" required>
      </div>

      <div class="mb-3">
        <label for="koordinat" class="form-label">Titik Koordinat</label>
        <input type="text" class="form-control" id="koordinat" name="koordinat" placeholder="-6.9147, 107.5413" required>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.peta_investasi.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
