@extends('layouts.admin')

@section('title', 'Edit Jenis Layanan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.jenis_layanan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Jenis Layanan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit Jenis Layanan
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.jenis_layanan.update', $layanan->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Nama Jenis Layanan</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
               value="{{ old('nama', $layanan->nama) }}" required>
        @error('nama')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea id="deskripsiLayanan" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
        @error('deskripsi')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.jenis_layanan.index') }}" class="btn btn-secondary">Batal</a>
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
        .create(document.querySelector('#deskripsiLayanan'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Deskripsi wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsiLayanan').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
