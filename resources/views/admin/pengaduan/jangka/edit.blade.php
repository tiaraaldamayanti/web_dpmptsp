@extends('layouts.admin')

@section('title', 'Edit Jangka Waktu Penyelesaian')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengaduan.jangka.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Edit Jangka Waktu Penyelesaian
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-warning text-white py-2">
    Form Edit Jangka Waktu Penyelesaian
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.pengaduan.jangka.update', $jangka->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3 text-center">
        @if(Str::endsWith($jangka->file, ['.jpg','.jpeg','.png']))
          <img src="{{ asset('storage/'.$jangka->file) }}" class="img-fluid rounded mb-2" style="max-height:200px; object-fit:cover;">
        @else
          <a href="{{ asset('storage/'.$jangka->file) }}" target="_blank" class="btn btn-info btn-sm mb-2">Lihat File Lama</a>
        @endif
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" class="form-control @error('file') is-invalid @enderror" id="file" name="file">
        @error('file')
          <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('admin.pengaduan.jangka.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
