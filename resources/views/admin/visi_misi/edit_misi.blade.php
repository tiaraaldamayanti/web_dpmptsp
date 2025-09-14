@extends('layouts.admin')

@section('title', 'Edit Misi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.visi_misi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
        ← Kembali | Edit Misi
    </a>
</div>

<div class="card mx-auto form-card">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Misi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
      <form action="{{ route('admin.misi.update', $misi->id) }}" method="POST">
          @csrf
          @method('PUT')

          <!-- Deskripsi -->
          <div class="mb-3">
              <label for="deskripsi" class="form-label">Deskripsi Misi</label>
              <textarea name="deskripsi" id="deskripsi" 
                        class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $misi->deskripsi) }}</textarea>
              @error('deskripsi')
                <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
          </div>

          <!-- Tombol -->
          <div class="d-flex justify-content-between">
              <a href="{{ route('admin.visi_misi.index') }}" class="btn btn-secondary">Batal</a>
              <button type="submit" class="btn btn-warning btn-edit">Update</button>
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
                    alert('Deskripsi Misi wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
