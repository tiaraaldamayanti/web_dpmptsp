@extends('layouts.admin')

@section('title', 'Edit SOP')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sop.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit SOP
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Edit SOP
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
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
          <div class="mt-2">
            <a href="{{ asset('uploads/' . $sop->file) }}" target="_blank" class="btn btn-sm btn-success">
              Unduh File Lama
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
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-secondary">Batal</a>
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
