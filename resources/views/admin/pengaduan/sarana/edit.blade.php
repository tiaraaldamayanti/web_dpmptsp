@extends('layouts.admin')

@section('title', 'Edit Sarana Pengaduan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.pengaduan.sarana.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Edit Sarana Pengaduan
  </a>
</div>

<div class="card mx-auto" style="max-width: 500px; width: 100%;">
  <div class="card-header bg-warning text-white py-2">
    Form Edit Sarana Pengaduan
  </div>
  <div class="card-body">
    <form action="{{ route('admin.pengaduan.sarana.update', $data->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="jenis" class="form-label">Jenis</label>
        <input type="text" class="form-control" id="jenis" name="jenis" value="{{ $data->jenis }}" required>
      </div>

      <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3" required>{{ $data->deskripsi }}</textarea>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('admin.pengaduan.sarana.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
