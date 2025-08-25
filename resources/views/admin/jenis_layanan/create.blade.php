@extends('layouts.admin')

@section('title', 'Tambah Jenis Layanan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.jenis_layanan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Jenis Layanan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
      <form action="{{ route('admin.jenis_layanan.store') }}" method="POST">
          @csrf
          <div class="mb-3">
              <label class="form-label">Nama Jenis Layanan</label>
              <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3"></textarea>
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('admin.jenis_layanan.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
