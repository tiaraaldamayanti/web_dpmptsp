@extends('layouts.admin')

@section('title', 'Tambah SOP - Admin DPMPTSP Cimahi')

@section('content')
{{-- Judul di luar kotak form, menempel di kiri --}}
<div class="mb-3">
  <a href="{{ route('admin.sop.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Tambah SOP / SP
  </a>
</div>

{{-- Form di tengah --}}
<div class="mx-auto" style="max-width: 700px;">
  <div class="card p-4">
    <form action="{{ route('admin.sop.store') }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Tentang</label>
        <input type="text" name="tentang" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
      </div>
      <div class="mb-3">
        <label class="form-label">File (PDF)</label>
        <input type="file" name="file" class="form-control" accept="application/pdf">
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.sop.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
