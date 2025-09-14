@extends('layouts.admin')

@section('title', 'Tambah Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.regulasi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah Peraturan Perizinan
  </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Tambah Regulasi
  </div>
  <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
    <form action="{{ route('admin.regulasi.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
          <label class="form-label">Tentang</label>
          <input type="text" name="tentang" class="form-control @error('tentang') is-invalid @enderror" 
                 value="{{ old('tentang') }}" required>
          @error('tentang')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea id="deskripsiRegulasi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="4">{{ old('deskripsi') }}</textarea>
          @error('deskripsi')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="mb-3">
          <label class="form-label">File (PDF)</label>
          <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept=".pdf">
          <small class="text-muted">Hanya PDF, ukuran maksimal 2MB</small>
          @error('file')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary">Batal</a>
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
        .create(document.querySelector('#deskripsiRegulasi'))
        .then(newEditor => {
            editor = newEditor;
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Isi deskripsi regulasi wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsiRegulasi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
