@extends('layouts.admin')

@section('title', 'Edit Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.regulasi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Peraturan Perizinan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
      <form action="{{ route('admin.regulasi.update', $regulasi->id) }}" 
            method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
              <label class="form-label">Tentang</label>
              <input type="text" name="tentang" class="form-control" value="{{ $regulasi->tentang }}" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Deskripsi</label>
              <textarea name="deskripsi" class="form-control" rows="3" required>{{ $regulasi->deskripsi }}</textarea>
          </div>
          <div class="mb-3">
              <label class="form-label">File (PDF)</label>
              @if($regulasi->file)
                  <p class="mb-2">
                      <a href="{{ asset('uploads/regulasi/'.$regulasi->file) }}" target="_blank" class="btn btn-sm btn-info">
                          Lihat File Lama
                      </a>
                  </p>
              @endif
              <input type="file" name="file" class="form-control" accept="application/pdf">
              <small class="text-muted">Kosongkan jika tidak ingin mengubah file.</small>
          </div>

          <button type="submit" class="btn btn-primary">Perbarui</button>
          <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
