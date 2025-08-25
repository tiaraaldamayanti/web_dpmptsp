@extends('layouts.admin')

@section('title', 'Tupoksi - Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Tugas Pokok dan Fungsi</h2>
  <a href="{{ route('admin.tupoksi.create') }}" class="btn btn-outline-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Tupoksi
  </a>
</div>

<div class="row">
@forelse($tupoksi as $item)
  <div class="col-md-4 mb-4">
    <div class="card shadow-sm h-100">
      @if($item->file)
        <div class="p-3 text-center" style="background-color: #f8f9fa; height: 200px; display: flex; align-items: center; justify-content: center;">
          <i class="fas fa-file-alt fa-3x text-secondary"></i>
        </div>
      @else
        <div class="p-3 text-center" style="background-color: #f8f9fa; height: 200px; display: flex; align-items: center; justify-content: center;">
          <span class="text-muted">Tidak ada file</span>
        </div>
      @endif

      <div class="card-body">
        <h6 class="card-title">{{ $item->judul }}</h6>
        <p class="card-text text-justify" style="font-size: 0.9rem;">
          {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 100) }}
        </p>
      </div>

      <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <div>
          @if($item->file)
            <a href="{{ asset('storage/' . $item->file) }}" target="_blank" class="btn btn-sm btn-info">
              <i class="fas fa-file-download"></i> Lihat File
            </a>
          @endif
        </div>
        <div>
          <a href="{{ route('admin.tupoksi.edit', $item->id) }}" class="btn btn-sm btn-success">
            <i class="fas fa-edit"></i> Edit
          </a>
          <form action="{{ route('admin.tupoksi.destroy', $item->id) }}" 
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
  </div>
@empty
  <div class="alert alert-warning text-center">Belum ada data tupoksi.</div>
@endforelse
</div>
@endsection
