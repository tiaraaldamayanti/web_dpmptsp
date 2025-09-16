@extends('layouts.admin')

@section('title', 'Edit Pengumuman - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.pengumuman.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
        ← Kembali | Edit Pengumuman
    </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Pengumuman
  </div>
  <div class="card-body" style="max-height: 67vh; overflow-y: auto;">
    <form action="{{ route('admin.pengumuman.update', $pengumuman->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" 
               id="judul" name="judul"
               class="form-control @error('judul') is-invalid @enderror" 
               value="{{ old('judul', $pengumuman->judul) }}" required>
        @error('judul')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Pengumuman</label>
        <textarea id="isi" name="isi" 
                  class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $pengumuman->isi) }}</textarea>
        @error('isi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar</label>
        <input type="file" 
              class="form-control @error('gambar') is-invalid @enderror" 
              id="gambar" name="gambar" accept="image/*">

        @if($pengumuman->gambar)
          <div class="mt-2">
          <img src="{{ asset('uploads/pengumuman/'.$pengumuman->gambar) }}" 
              alt="Gambar Pengumuman" width="150" class="rounded">
          </div>
        @endif

        @error('gambar')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" 
               id="tanggal" name="tanggal"
               class="form-control @error('tanggal') is-invalid @enderror" 
               value="{{ old('tanggal', $pengumuman->tanggal) }}" required>
        @error('tanggal')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-secondary">Batal</a>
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
