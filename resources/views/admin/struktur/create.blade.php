@extends('layouts.admin')

@section('title', 'Tambah Struktur Organisasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.struktur.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Struktur Organisasi
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 400px; max-width: 100%;">
      <form action="{{ route('admin.struktur.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
              <label class="form-label">Upload Foto / PDF</label>
              <input type="file" name="file" class="form-control" accept="image/*,application/pdf" required>
              <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
              {{-- Pesan Error --}}
              @error('file')
                  <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('admin.struktur.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
