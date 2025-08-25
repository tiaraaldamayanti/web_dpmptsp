@extends('layouts.admin')

@section('title', 'Edit Jenis Layanan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.jenis_layanan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Jenis Layanan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
    <form action="{{ route('admin.jenis_layanan.update', $layanan->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Nama Jenis Layanan</label>
        <input type="text" name="nama" class="form-control" value="{{ $layanan->nama }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4">{{ $layanan->deskripsi }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.jenis_layanan.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
