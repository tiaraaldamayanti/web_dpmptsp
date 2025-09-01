@extends('layouts.admin')

@section('title', 'Edit Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.regulasi.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Peraturan Perizinan
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit Regulasi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.regulasi.update', $regulasi->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
          <label class="form-label">Tentang</label>
          <input type="text" name="tentang" class="form-control @error('tentang') is-invalid @enderror" 
                 value="{{ old('tentang', $regulasi->tentang) }}" required>
          @error('tentang')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="mb-3">
          <label class="form-label">Deskripsi</label>
          <textarea id="deskripsi" name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $regulasi->deskripsi) }}</textarea>
          @error('deskripsi')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="mb-3">
          <label class="form-label">File (PDF)</label>
          @if($regulasi->file)
              <p class="mb-2">
                  <a href="{{ asset('uploads/regulasi/'.$regulasi->file) }}" target="_blank" class="btn btn-sm btn-info">
                      Lihat File Lama
                  </a>
              </p>
          @endif
          <input type="file" name="file" class="form-control @error('file') is-invalid @enderror" accept="application/pdf">
          <small class="text-muted">Kosongkan jika tidak ingin mengubah file.</small>
          @error('file')
              <div class="text-danger mt-1">{{ $message }}</div>
          @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.regulasi.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>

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
                    alert('Isi deskripsi regulasi wajib diisi!');
                    return false;
                }
                document.querySelector('#deskripsi').value = data;
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
