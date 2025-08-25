@extends('layouts.admin')

@section('title', 'Edit SOP - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sop.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit SOP
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
    <form action="{{ route('admin.sop.update', $sop->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Tentang</label>
        <input type="text" name="tentang" class="form-control" value="{{ $sop->tentang }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="4" required>{{ $sop->deskripsi }}</textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">File SOP (PDF)</label>
        <input type="file" name="file" class="form-control" accept="application/pdf">
        @if($sop->file)
          <div class="mt-2">
            <small class="d-block mb-1 text-muted">File saat ini:</small>
            <a href="{{ asset('uploads/' . $sop->file) }}" target="_blank" class="btn btn-sm btn-success">
              <i class="fas fa-download me-1"></i> Unduh File Lama
            </a>
          </div>
        @endif
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
