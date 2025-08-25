@extends('layouts.admin')

@section('title', 'Edit Profil Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.profil.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Profil
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-primary text-white py-2">
    Form Edit Profil Dinas
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.profil.update', $profil->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" value="{{ $profil->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        @if($profil->gambar)
          <div class="mb-2">
            <img src="{{ asset('uploads/' . $profil->gambar) }}" alt="Gambar Lama" class="img-thumbnail" width="150">
          </div>
        @endif
        <input type="file" class="form-control" id="gambar" name="gambar">
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Isi Narasi Profil</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $profil->deskripsi }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
