@extends('layouts.admin')

@section('title', 'Edit Struktur Organisasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.struktur.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Struktur Organisasi
  </a>
</div>

<div class="card mx-auto" style="max-width: 440px; width: 100%;">
  <div class="card-header bg-success text-white py-2">
    Form Edit Struktur Organisasi
  </div>
  <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
    <form action="{{ route('admin.struktur.update', $struktur->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      {{-- Preview File Lama --}}
      @if($struktur->file)
        <div class="mb-3 text-center">
          @if(Str::endsWith($struktur->file, ['.jpg','.jpeg','.png']))
            <img src="{{ asset('uploads/' . $struktur->file) }}" alt="Struktur Organisasi" class="img-fluid rounded">
          @else
            <embed src="{{ asset('uploads/' . $struktur->file) }}" type="application/pdf" width="100%" height="200px"/>
          @endif
        </div>
      @endif

      {{-- Upload File Baru --}}
      <div class="mb-3">
        <label for="file" class="form-label">Upload File Baru (Opsional)</label>
        <input type="file" class="form-control" id="file" name="file" accept=".jpg,.jpeg,.png,.pdf">
        <small class="text-muted">Ukuran maksimal 2MB. Format: JPG, JPEG, PNG, PDF.</small>
        @if($struktur->file)
          <small>File saat ini: <a href="{{ asset('uploads/' . $struktur->file) }}" target="_blank">Lihat</a></small>
        @endif
        {{-- Pesan Error --}}
        @error('file')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.struktur.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
