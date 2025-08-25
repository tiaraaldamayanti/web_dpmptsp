@extends('layouts.admin')

@section('title', 'Edit Sejarah')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.sejarah.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Sejarah
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-success text-white py-2">
    Form Edit Sejarah
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.sejarah.update', $sejarah->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" value="{{ $sejarah->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        @if($sejarah->gambar)
          <div class="mb-2">
            <img src="{{ asset('storage/' . $sejarah->gambar) }}" alt="Gambar Lama" class="img-thumbnail" width="150">
          </div>
        @endif
        <input type="file" class="form-control" id="gambar" name="gambar">
      </div>

      <div class="mb-3">
        <label for="narasi" class="form-label">Isi Narasi Sejarah</label>
        <textarea class="form-control" id="narasi" name="narasi" rows="3" required>{{ $sejarah->narasi }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('admin.sejarah.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
