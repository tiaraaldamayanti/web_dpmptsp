@extends('layouts.admin')

@section('title', 'Edit Nilai IKM')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.ikm.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Nilai IKM
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Nilai IKM
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.ikm.update', $ikm->id) }}" method="POST">
      @csrf
      @method('PUT')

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
               value="{{ old('nilai', $ikm->nilai) }}" required>
        @error('nilai')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <a href="{{ route('admin.ikm.index') }}" class="btn btn-secondary">Batal</a>
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
      </div>
    </form>

    @include('layouts.konfirmasi.edit')
  </div>
</div>

{{-- CSS khusus form agar konsisten responsif --}}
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
