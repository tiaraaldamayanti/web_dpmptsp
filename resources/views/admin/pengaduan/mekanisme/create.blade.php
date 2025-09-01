@extends('layouts.admin')

@section('title', 'Tambah Mekanisme Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengaduan.mekanisme.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Tambah Mekanisme Pengaduan
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Mekanisme Pengaduan
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.pengaduan.mekanisme.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="file" class="form-label">Upload File / Foto</label>
        <input type="file" class="form-control" id="file" name="file" required>
        <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF</small>
        @error('file')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.pengaduan.mekanisme.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
