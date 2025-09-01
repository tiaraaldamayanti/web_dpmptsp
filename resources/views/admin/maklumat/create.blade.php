@extends('layouts.admin')

@section('title', 'Tambah Maklumat - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.maklumat.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Maklumat
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 400px; max-width: 100%;">
      <form action="{{ route('admin.maklumat.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
            <label class="form-label">Upload Foto / PDF</label>
            <input type="file" name="file" class="form-control" accept="image/*,application/pdf" required>
                          <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
            @error('file')
              <small class="text-danger">{{ $message }}</small>
            @enderror
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('admin.maklumat.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
