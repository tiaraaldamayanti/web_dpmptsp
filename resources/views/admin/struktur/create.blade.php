@extends('layouts.admin')

@section('title', 'Tambah Struktur Organisasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.struktur.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Struktur Organisasi
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4 form-card">
      <form action="{{ route('admin.struktur.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
              <label class="form-label">Upload Foto / PDF</label>
              <input type="file" name="file" 
                     class="form-control @error('file') is-invalid @enderror" 
                     accept="image/*,application/pdf" required>
              <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
              @error('file')
                  <div class="text-danger small mt-1">{{ $message }}</div>
              @enderror
          </div>
          <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
              <a href="{{ route('admin.struktur.index') }}" class="btn btn-secondary">Batal</a>
          </div>
      </form>
      @include('layouts.konfirmasi.tambah')
  </div>
</div>

{{-- CSS khusus form agar responsif --}}
<style>
  .form-card {
    width: 100% !important;
    max-width: 440px !important; /* default HP */
  }

  @media (min-width: 768px) {
    .form-card {
      max-width: 720px !important; /* tablet */
    }
  }

  @media (min-width: 1200px) {
    .form-card {
      max-width: 1000px !important; /* desktop */
    }
  }
</style>
@endsection
