@extends('layouts.admin')

@section('title', 'Edit Sejarah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sejarah.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Sejarah
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-success text-white py-2">
    Form Edit Sejarah
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.sejarah.update', $sejarah->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" 
               class="form-control @error('judul') is-invalid @enderror" 
               id="judul" name="judul" 
               value="{{ old('judul', $sejarah->judul) }}" required>
        @error('judul')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        @if($sejarah->gambar)
          <div class="mb-2">
            <img src="{{ asset('storage/' . $sejarah->gambar) }}" 
                 alt="Gambar Lama" class="img-thumbnail" width="150">
          </div>
        @endif
        <input type="file" 
               class="form-control @error('gambar') is-invalid @enderror" 
               id="gambar" name="gambar" 
               accept=".jpg,.jpeg,.png">
        <small class="text-muted">Hanya JPG/PNG, ukuran maksimal 1MB</small>
        @error('gambar')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="narasi" class="form-label">Isi Narasi Sejarah</label>
        <textarea class="form-control @error('narasi') is-invalid @enderror" 
                  id="narasi" name="narasi" required>{{ old('narasi', $sejarah->narasi) }}</textarea>
        @error('narasi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
    @include('layouts.konfirmasi.edit')
  </div>
</div>

{{-- CSS khusus form agar responsif --}}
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
        .create(document.querySelector('#narasi'))
        .then(newEditor => {
            editor = newEditor;

            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi narasi sejarah wajib diisi!');
                    return false;
                }
                document.querySelector('#narasi').value = data;
            });
        })
        .catch(error => {
            console.error(error);
        });
});
</script>
@endsection
