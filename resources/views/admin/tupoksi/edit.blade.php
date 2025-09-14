@extends('layouts.admin')

@section('title', 'Edit Tupoksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.tupoksi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Tupoksi
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-success text-white py-2">
    Form Edit Tupoksi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.tupoksi.update', $tupoksi->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" 
               class="form-control @error('judul') is-invalid @enderror" 
               id="judul" name="judul" 
               value="{{ old('judul', $tupoksi->judul) }}" required>
        @error('judul')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" 
               class="form-control @error('file') is-invalid @enderror" 
               id="file" name="file" accept=".pdf,.doc,.docx">
        <small class="text-muted">Hanya PDF/DOCX, ukuran maksimal 2MB</small>
        @if($tupoksi->file)
          <div class="mt-2">
            <small>File saat ini: 
              <a href="{{ asset('uploads/' . $tupoksi->file) }}" target="_blank">Lihat</a>
            </small>
          </div>
        @endif
        @error('file')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi Tupoksi</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                  id="deskripsi" name="deskripsi">{{ old('deskripsi', $tupoksi->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.tupoksi.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
    @include('layouts.konfirmasi.edit')
  </div>
</div>

{{-- CSS konsisten untuk form --}}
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

{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    let editor;
    ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi deskripsi tupoksi wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
