@extends('layouts.admin')

@section('title', 'Edit Berita - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.berita.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Berita
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Berita
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Judul Berita</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
               value="{{ old('judul', $berita->judul) }}" required>
        @error('judul')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Isi Berita</label>
        <textarea id="isiBerita" name="isi" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $berita->isi) }}</textarea>
        @error('isi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="row mb-3">
        <div class="col-md-6">
          <label class="form-label">Upload Gambar (biarkan kosong jika tidak diubah)</label>
          <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
          <small class="text-muted">Ukuran maksimal 1MB. Format: JPG, JPEG, PNG.</small>
          @error('gambar')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>

        <div class="col-md-6">
          <label class="form-label">Tanggal Berita</label>
          <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
                 value="{{ old('tanggal', $berita->tanggal) }}" required>
          @error('tanggal')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
        </div>
      </div>

      @if($berita->gambar)
        <div class="mb-3 text-center">
          <small class="d-block mb-1 text-muted">Gambar saat ini:</small>
          <img src="{{ asset('storage/' . $berita->gambar) }}" 
               alt="Gambar Berita"
               class="img-fluid rounded shadow-sm"
               style="max-height: 250px; object-fit: contain;">
        </div>
      @endif

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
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
        .create(document.querySelector('#isiBerita'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi berita wajib diisi!');
                    return false;
                }
                document.querySelector('#isiBerita').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
