@extends('layouts.admin')

@section('title', 'Edit Penghargaan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.penghargaan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Penghargaan
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-warning text-dark py-2">
    Form Edit Penghargaan
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.penghargaan.update', $penghargaan->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" class="form-control" id="judul" name="judul" 
               value="{{ old('judul', $penghargaan->judul) }}" required>
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ old('deskripsi', $penghargaan->deskripsi) }}</textarea>
      </div>

      <div class="mb-3">
        <label for="gambar" class="form-label">Gambar Penghargaan</label>
        
        {{-- Preview gambar lama jika ada --}}
        @if(!empty($penghargaan->gambar))
          <div class="mb-2 text-center">
            <img src="{{ asset('uploads/penghargaan/'.$penghargaan->gambar) }}" 
                 class="img-fluid rounded" style="max-height:150px;">
          </div>
        @endif

        <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
        <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar.</small>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" class="form-control" id="tanggal" name="tanggal" 
               value="{{ old('tanggal', $penghargaan->tanggal) }}" required>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.penghargaan.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
