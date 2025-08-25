@extends('layouts.admin')

@section('title', 'Tambah Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.regulasi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Peraturan Perizinan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
      <form action="{{ route('admin.regulasi.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
              <label class="form-label">Tentang</label>
              <input type="text" name="tentang" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
          </div>
          <div class="mb-3">
              <label class="form-label">File (PDF)</label>
              <input type="file" name="file" class="form-control" accept="application/pdf">
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
