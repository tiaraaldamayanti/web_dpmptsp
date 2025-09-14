@extends('layouts.admin')

@section('title', 'Edit Profil Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.profil.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Profil
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-success text-white py-2">
    Form Edit Profil Dinas
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <!-- Judul -->
      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" 
               class="form-control @error('judul') is-invalid @enderror" 
               id="judul" name="judul" 
               value="{{ old('judul', $profil->judul) }}" required>
        @error('judul')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- Gambar -->
      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        @if($profil->gambar)
          <div class="mb-2">
            <img src="{{ asset('uploads/' . $profil->gambar) }}" 
                 alt="Gambar Lama" class="img-thumbnail" width="150">
          </div>
        @endif
        <input type="file" 
               class="form-control @error('gambar') is-invalid @enderror" 
               id="gambar" name="gambar" 
               accept=".jpg,.jpeg,.png">
        <small class="text-muted">
          Format diperbolehkan: JPG, PNG. Maksimal 2MB
        </small>
        @error('gambar')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- File -->
      <div class="mb-3">
        <label for="file" class="form-label">Upload File</label>
        @if($profil->file)
          <div class="mb-2">
            @php
              $ext = pathinfo($profil->file, PATHINFO_EXTENSION);
            @endphp

            @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
              <img src="{{ asset('uploads/' . $profil->file) }}" 
                   alt="File Lama" class="img-thumbnail" width="150">
            @else
              <a href="{{ asset('uploads/' . $profil->file) }}" target="_blank">
                Lihat File Lama ({{ strtoupper($ext) }})
              </a>
            @endif
          </div>
        @endif
        <input type="file" 
               class="form-control @error('file') is-invalid @enderror" 
               id="file" name="file" 
               accept=".jpg,.jpeg,.png,.pdf,.xlsx,.xls,.csv">
        <small class="text-muted">
          Format diperbolehkan: JPG, PNG, PDF, Excel (XLSX/XLS/CSV). Maksimal 2MB
        </small>
        @error('file')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- Deskripsi -->
      <div class="mb-3">
        <label for="deskripsi" class="form-label">Isi Narasi Profil</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                  id="deskripsi" name="deskripsi">{{ old('deskripsi', $profil->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <!-- Tombol -->
      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
    @include('layouts.konfirmasi.edit')
  </div>
</div>

{{-- CSS khusus form agar konsisten responsif --}}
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
                    alert('Isi narasi profil wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
