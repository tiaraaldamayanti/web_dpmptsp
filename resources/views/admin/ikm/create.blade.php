@extends('layouts.admin')

@section('title', 'Tambah Nilai IKM')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.ikm.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Nilai IKM
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Nilai IKM
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.ikm.store') }}" method="POST">
      @csrf

      <!-- Tahun -->
      <div class="mb-3">
        <label for="tahun" class="form-label">Tahun</label>
        <input type="number" 
               class="form-control @error('tahun') is-invalid @enderror" 
               id="tahun" 
               name="tahun" 
               value="{{ old('tahun', $ikm->tahun ?? '') }}" required>
        @error('tahun')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- Nilai -->
      <div class="mb-3">
        <label for="nilai" class="form-label">Nilai</label>
        <input type="text" 
               class="form-control @error('nilai') is-invalid @enderror" 
               id="nilai" name="nilai" 
               value="{{ old('nilai') }}" required>
        @error('nilai')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        <a href="{{ route('admin.ikm.index') }}" class="btn btn-secondary">Batal</a>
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
