@extends('layouts.admin')

@section('title', 'Tambah Pengumuman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengumuman.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Pengumuman
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Pengumuman
  </div>
  <div class="card-body" style="max-height: 67vh; overflow-y: auto;">
    <form action="{{ route('admin.pengumuman.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" 
               class="form-control @error('judul') is-invalid @enderror" 
               id="judul" name="judul" 
               value="{{ old('judul') }}" required>
        @error('judul')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Pengumuman</label>
        <textarea class="form-control @error('isi') is-invalid @enderror" 
                  id="isi" name="isi">{{ old('isi') }}</textarea>
        @error('isi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar</label>
        <input type="file" 
              class="form-control @error('gambar') is-invalid @enderror" 
              id="gambar" name="gambar" accept="image/*">
        @error('gambar')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" 
               class="form-control @error('tanggal') is-invalid @enderror" 
               id="tanggal" name="tanggal" 
               value="{{ old('tanggal') }}" required>
        @error('tanggal')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
    @include('layouts.konfirmasi.tambah')
  </div>
</div>

{{-- CSS konsisten untuk semua form --}}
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

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let editor;
    ClassicEditor
      .create(document.querySelector('#isi'))
      .then(newEditor => {
          editor = newEditor;
          const form = document.querySelector('form');
          form.addEventListener('submit', function(e) {
              const data = editor.getData();
              if (data.trim() === '') {
                  e.preventDefault();
                  alert('Isi pengumuman wajib diisi!');
                  return false;
              }
              document.querySelector('#isi').value = data;
          });
      })
      .catch(error => console.error(error));
});
</script>
@endsection
