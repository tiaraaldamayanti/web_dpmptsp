@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.struktur.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Struktur Organisasi
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-success text-white py-2">
    Form Edit Struktur Organisasi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.struktur.update', $struktur->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Preview File Lama --}}
      @if($struktur->file)
        <div class="mb-3 text-center">
          @if(Str::endsWith($struktur->file, ['.jpg','.jpeg','.png']))
            <img src="{{ asset('uploads/' . $struktur->file) }}" alt="Struktur Organisasi" class="img-fluid rounded">
          @else
            <embed src="{{ asset('uploads/' . $struktur->file) }}" type="application/pdf" width="100%" height="200px"/>
          @endif
        </div>
      @endif

      {{-- Upload File Baru --}}
      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf">
        <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
        @if($struktur->file)
          <small class="d-block mt-1">File saat ini: <a href="{{ asset('uploads/' . $struktur->file) }}" target="_blank">Lihat</a></small>
        @endif
        @error('file')
          <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <a href="{{ route('admin.struktur.index') }}" class="btn btn-secondary">Batal</a>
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
