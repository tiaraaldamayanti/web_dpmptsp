@extends('layouts.admin')

@section('title', 'Edit Berita - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.berita.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Berita
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
    <form action="{{ route('admin.berita.update', ['berita' => $berita->id]) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ $berita->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Berita</label>
        <textarea name="isi" class="form-control" rows="6" required>{{ $berita->isi }}</textarea>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $berita->tanggal }}" required>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar (biarkan kosong jika tidak diubah)</label>
        <input type="file" name="gambar" class="form-control">
        @if($berita->gambar)
          <div class="mt-2">
            <small class="d-block mb-1 text-muted">Gambar saat ini:</small>
            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="Gambar Berita" class="img-thumbnail" style="max-width: 200px;">
          </div>
        @endif
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
