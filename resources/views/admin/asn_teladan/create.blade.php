@extends('layouts.admin')

@section('title', 'Tambah ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.asn_teladan.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Tambah ASN Teladan
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 400px; max-width: 100%;">
      <form action="{{ route('admin.asn_teladan.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          <div class="mb-3">
              <label class="form-label">Tahun</label>
              <input type="number" name="tahun" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Upload Foto Sertifikat</label>
              <input type="file" name="file" class="form-control" accept="image/*" required>
          </div>
          <button type="submit" class="btn btn-primary">Simpan</button>
          <a href="{{ route('admin.asn_teladan.index') }}" class="btn btn-secondary">Batal</a>
      </form>
  </div>
</div>
@endsection
