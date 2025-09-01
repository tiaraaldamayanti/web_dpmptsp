@extends('layouts.admin')

@section('title', 'Edit Maklumat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.maklumat.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Maklumat
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-success text-white py-2">
    Form Edit Maklumat
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.maklumat.update', $maklumat->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" class="form-control" id="file" name="file">
                      <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
        @error('file')
          <small class="text-danger">{{ $message }}</small>
        @enderror
        @if($maklumat->file)
          <small>File saat ini: 
            <a href="{{ asset('uploads/' . $maklumat->file) }}" target="_blank">Lihat</a>
          </small>
        @endif
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.maklumat.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
