@extends('layouts.admin')

@section('title', 'Tambah ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.asn_teladan.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Tambah ASN Teladan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 400px; max-width: 100%;">
      <form action="{{ route('admin.asn_teladan.store') }}" method="POST" enctype="multipart/form-data">
          @csrf

          <div class="mb-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" value="{{ old('tahun') }}" required>
              @error('tahun')
                  <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
          </div>

          <div class="mb-3">
              <label class="form-label">Upload Foto Sertifikat</label>
              <input type="file" name="file" class="form-control" accept="image/*" required>
              <small class="text-muted">Ukuran maksimal 4MB. Format: JPG, JPEG, PNG</small>
              @error('file')
                  <div class="text-danger mt-1">{{ $message }}</div>
              @enderror
          </div>

          <div class="d-flex justify-content-between">
              <button type="submit" class="btn btn-primary">Simpan</button>
              <a href="{{ route('admin.asn_teladan.index') }}" class="btn btn-secondary">Batal</a>
          </div>
      </form>
  </div>
</div>
@endsection
