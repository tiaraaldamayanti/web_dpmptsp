@extends('layouts.admin')

@section('title', 'Sejarah - Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Sejarah Dinas</h2>
  <a href="{{ route('admin.sejarah.create') }}" class="btn btn-outline-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Sejarah
  </a>
</div>

<div class="row">
@forelse($sejarah as $item)
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100">
      @if($item->gambar)
        <img src="{{ asset('storage/' . $item->gambar) }}" 
             class="card-img-top p-2" 
             alt="Gambar Sejarah"
             style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
      @endif
      <div class="card-body">
        <h6 class="card-title">{{ $item->judul }}</h6>
        <p class="card-text text-justify" style="font-size: 0.9rem;">
          {{ \Illuminate\Support\Str::limit(strip_tags($item->narasi), 100) }}
        </p>
      </div>
      <div class="card-footer bg-white">
        <a href="{{ route('admin.sejarah.edit', $item->id) }}" class="btn btn-sm btn-success">
          <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('admin.sejarah.destroy', $item->id) }}" 
              method="POST" 
              class="d-inline" 
              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger">
            <i class="fas fa-trash"></i> Hapus
          </button>
        </form>
      </div>
    </div>
  </div>
@empty
  <div class="alert alert-warning text-center">Belum ada data sejarah.</div>
@endforelse
</div>
@endsection
