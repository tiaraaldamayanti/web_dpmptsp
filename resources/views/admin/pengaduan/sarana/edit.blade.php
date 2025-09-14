@extends('layouts.admin')

@section('title', 'Edit Sarana Pengaduan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengaduan.sarana.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Sarana Pengaduan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-warning text-white py-2">
    Form Edit Sarana Pengaduan
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.pengaduan.sarana.update', $data->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="jenis" class="form-label">Jenis</label>
        <input type="text" class="form-control @error('jenis') is-invalid @enderror" id="jenis" name="jenis" 
               value="{{ old('jenis', $data->jenis) }}" required>
        @error('jenis')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $data->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.pengaduan.sarana.index') }}" class="btn btn-secondary">Batal</a>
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
