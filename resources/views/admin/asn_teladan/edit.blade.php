@extends('layouts.admin')

@section('title', 'Edit ASN Teladan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.asn_teladan.index') }}" class="text-decoration-none fs-5">
    ← Kembali | Edit ASN Teladan
  </a>
</div>

<div class="card mx-auto" style="max-width: 500px; width: 100%;">
  <div class="card-header bg-warning text-white py-2">
    Form Edit ASN Teladan
  </div>
  <div class="card-body">
    <form action="{{ route('admin.asn_teladan.update', $data->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="tahun" class="form-label">Tahun</label>
        <input type="number" class="form-control" id="tahun" name="tahun" 
               value="{{ old('tahun', $data->tahun) }}" required>
        @error('tahun')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="mb-3 text-center">
        @if(Str::endsWith($data->file, ['.jpg','.jpeg','.png']))
            <img src="{{ asset('uploads/'.$data->file) }}" 
                 class="img-fluid rounded mb-2" style="max-height:200px; object-fit:cover;">
        @else
            <a href="{{ asset('uploads/'.$data->file) }}" target="_blank" 
               class="btn btn-info btn-sm w-100 mb-2">Lihat File Saat Ini</a>
        @endif
      </div>

      <div class="mb-3">
        <label for="file" class="form-label">Ganti File/Foto</label>
        <input type="file" class="form-control" id="file" name="file">
        <small class="text-muted">Kosongkan jika tidak ingin mengganti. Ukuran maksimal 4MB. Format: JPG, JPEG, PNG</small>
        @error('file')
            <div class="text-danger mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="{{ route('admin.asn_teladan.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
