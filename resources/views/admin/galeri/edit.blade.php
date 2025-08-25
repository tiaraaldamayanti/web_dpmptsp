@extends('layouts.admin')

@section('title', 'Edit Galeri - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.galeri.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Galeri
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $galeri->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $galeri->tanggal }}" required>
      </div>

      <div class="mb-3">
        <label for="foto" class="form-label">Upload Foto (biarkan kosong jika tidak diubah)</label>
        <input type="file" name="foto" class="form-control">
        @if($galeri->foto)
          <div class="mt-2">
            <small class="d-block mb-1 text-muted">Foto saat ini:</small>
            <img src="{{ asset('uploads/' . $galeri->foto) }}" alt="Foto Galeri" class="img-thumbnail" style="max-width: 200px;">
          </div>
        @endif
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
