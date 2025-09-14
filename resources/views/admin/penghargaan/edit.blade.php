@extends('layouts.admin')

@section('title', 'Edit Penghargaan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.penghargaan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Penghargaan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit Penghargaan
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.penghargaan.update', $penghargaan->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" 
               value="{{ old('judul', $penghargaan->judul) }}" required>
        @error('judul')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea id="deskripsiPenghargaanEdit" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $penghargaan->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Gambar Penghargaan</label>
        @if(!empty($penghargaan->gambar))
          <div class="mb-2 text-center">
            <img src="{{ asset('uploads/penghargaan/'.$penghargaan->gambar) }}" 
                 class="img-fluid rounded" style="max-height:150px;">
          </div>
        @endif
        <input type="file" name="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
        <small class="text-muted">Ukuran maksimal 1MB. Format: JPG, JPEG, PNG.</small>
        @error('gambar')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
               value="{{ old('tanggal', $penghargaan->tanggal) }}" required>
        @error('tanggal')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.penghargaan.index') }}" class="btn btn-secondary">Batal</a>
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
        .create(document.querySelector('#deskripsiPenghargaanEdit'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi deskripsi penghargaan wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsiPenghargaanEdit').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
