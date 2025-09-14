@extends('layouts.admin')

@section('title', 'Tambah Artikel - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.artikel.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Artikel
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Artikel
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.artikel.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul Artikel</label>
        <input type="text" id="judul" name="judul" 
               class="form-control @error('judul') is-invalid @enderror"
               value="{{ old('judul') }}" required>
        @error('judul')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="isiArtikel" class="form-label">Isi Artikel</label>
        <textarea id="isiArtikel" name="isi" 
                  class="form-control @error('isi') is-invalid @enderror">{{ old('isi') }}</textarea>
        @error('isi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label for="gambar" class="form-label">Upload Gambar</label>
          <input type="file" id="gambar" name="gambar" 
                 class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
          <small class="text-muted">Ukuran maksimal 1MB. Format: JPG, JPEG, PNG.</small>
          @error('gambar')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label for="tanggal" class="form-label">Tanggal Artikel</label>
          <input type="date" id="tanggal" name="tanggal" 
                 class="form-control @error('tanggal') is-invalid @enderror"
                 value="{{ old('tanggal') }}" required>
          @error('tanggal')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-secondary">Batal</a>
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

{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let editor;
    ClassicEditor
        .create(document.querySelector('#isiArtikel'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi artikel wajib diisi!');
                    return false;
                }
                document.querySelector('#isiArtikel').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
