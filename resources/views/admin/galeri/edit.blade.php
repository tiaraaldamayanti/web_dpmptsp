@extends('layouts.admin')

@section('title', 'Edit Galeri - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.galeri.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Galeri
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Galeri
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Judul Galeri</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
               value="{{ old('judul', $galeri->judul) }}" required>
        @error('judul')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea id="deskripsiGaleri" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $galeri->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      {{-- Tambahan input tanggal kegiatan --}}
      <div class="mb-3">
        <label class="form-label">Tanggal Kegiatan</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', $galeri->tanggal ? \Carbon\Carbon::parse($galeri->tanggal)->format('Y-m-d') : '') }}"
        @error('tanggal')
              <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Upload Foto (biarkan kosong jika tidak diubah)</label>
        <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
        <small class="text-muted">Ukuran maksimal 1MB. Format: JPG, JPEG, PNG, GIF</small>
        @error('foto')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror

        @if($galeri->foto)
          <div class="mt-2">
            <small class="d-block mb-1 text-muted">Foto saat ini:</small>
            <img src="{{ asset('storage/'.$galeri->foto) }}" class="img-thumbnail" style="max-width: 200px;">
          </div>
        @endif
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Batal</a>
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

{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let editor;
    ClassicEditor
        .create(document.querySelector('#deskripsiGaleri'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                document.querySelector('#deskripsiGaleri').value = editor.getData();
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
