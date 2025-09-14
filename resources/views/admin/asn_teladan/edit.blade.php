@extends('layouts.admin')

@section('title', 'Edit ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.asn_teladan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit ASN Teladan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit ASN Teladan
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.asn_teladan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="tahun" class="form-label">Tahun</label>
        <input type="number" class="form-control @error('tahun') is-invalid @enderror" id="tahun" name="tahun" 
               value="{{ old('tahun', $data->tahun) }}" required>
        @error('tahun')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3 text-center">
        @if(Str::endsWith($data->file, ['.jpg','.jpeg','.png']))
            <img src="{{ asset('uploads/'.$data->file) }}" 
                 class="img-fluid rounded mb-2" style="max-height:200px; object-fit:cover;">
        @else
            <a href="{{ asset('uploads/'.$data->file) }}" target="_blank" 
               class="btn btn-info btn-sm w-100 mb-2">Lihat File Saat Ini</a>
        @endif
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Ganti File/Foto</label>
        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti. Ukuran maksimal 4MB. Format: JPG, JPEG, PNG</small>
        @error('file')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.asn_teladan.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
    @include('layouts.konfirmasi.edit')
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
