@extends('layouts.admin')

@section('title', 'Edit SOP - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sop.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit SOP
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit SOP
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.sop.update', $sop->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="tentang" class="form-label">Tentang</label>
        <input type="text" 
               class="form-control @error('tentang') is-invalid @enderror" 
               id="tentang" name="tentang" 
               value="{{ old('tentang', $sop->tentang) }}" required>
        @error('tentang')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Upload File (PDF)</label>
        <input type="file" 
               class="form-control @error('file') is-invalid @enderror" 
               id="file" name="file" accept=".pdf">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti file</small>
        @error('file')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror

        @if($sop->file)
          <div class="mt-2 text-center">
            <a href="{{ asset('uploads/' . $sop->file) }}" target="_blank" class="btn btn-sm btn-info">
              Unduh File Saat Ini
            </a>
          </div>
        @endif
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi SOP</label>
        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                  id="deskripsi" name="deskripsi">{{ old('deskripsi', $sop->deskripsi) }}</textarea>
        @error('deskripsi')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning btn-edit">Update</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-secondary">Batal</a>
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
        .create(document.querySelector('#deskripsi'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi deskripsi SOP wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
