@extends('layouts.admin')

@section('title', 'Tambah ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.asn_teladan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah ASN Teladan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah ASN Teladan
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
      <form action="{{ route('admin.asn_teladan.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control @error('tahun') is-invalid @enderror" value="{{ old('tahun') }}" required>
              @error('tahun')
                  <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
          </div>

          <div class="mb-3">
              <label class="form-label">Upload Foto Sertifikat</label>
              <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept="image/*" required>
              <small class="text-muted">Ukuran maksimal 4MB. Format: JPG, JPEG, PNG</small>
              @error('file')
                  <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
          </div>

          <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
              <a href="{{ route('admin.asn_teladan.index') }}" class="btn btn-secondary">Batal</a>
          </div>
      </form>
      @include('layouts.konfirmasi.tambah')
  </div>
</div>

{{-- CSS konsisten --}}
<style>
  .form-card {
    width: 100% !important;
    max-width: 440px !important; /* HP */
  }

  @media (min-width: 768px) {
    .form-card {
      max-width: 720px !important; /* Tablet */
    }
  }

  @media (min-width: 1200px) {
    .form-card {
      max-width: 1000px !important; /* Desktop */
    }
  }
</style>
@endsection
