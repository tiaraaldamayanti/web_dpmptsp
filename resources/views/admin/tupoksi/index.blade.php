@extends('layouts.admin')

@section('title', 'Tupoksi - Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
  <h2 class="mb-2 mb-sm-0">Tugas Pokok dan Fungsi</h2>
  <a href="{{ route('admin.tupoksi.create') }}" class="btn btn-outline-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Tupoksi
  </a>
</div>

{{-- Notifikasi sukses --}}
@if(session('success'))
  <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="row">
@forelse($tupoksi as $item)
  <div class="col-lg-4 col-md-6 col-12 mb-4">
    <div class="card shadow-sm h-100">
      <div class="p-3 text-center" style="background-color: #f8f9fa; height: 200px; display: flex; align-items: center; justify-content: center;">
        @if($item->file)
          <i class="fas fa-file-alt fa-3x text-secondary"></i>
        @else
          <span class="text-muted">Tidak ada file</span>
        @endif
      </div>
      <div class="card-body">
        <h6 class="card-title">{{ $item->judul }}</h6>
        <p class="card-text text-justify" style="font-size: 0.9rem; word-break: break-word;">
          {!! \Illuminate\Support\Str::limit($item->deskripsi, 100) !!}
        </p>
      </div>
      <div class="card-footer bg-white d-flex flex-wrap gap-2">
        <!-- Tombol Lihat -->
        <button type="button" class="btn btn-sm btn-primary flex-grow-1" 
                data-bs-toggle="modal" data-bs-target="#modalTupoksi{{ $item->id }}">
          <i class="fas fa-eye"></i> Lihat
        </button>
        <!-- Tombol Edit -->
        <a href="{{ route('admin.tupoksi.edit', $item->id) }}" 
           class="btn btn-sm btn-success flex-grow-1">
          <i class="fas fa-edit"></i> Edit
        </a>
        <!-- Tombol Hapus -->
        <form action="{{ route('admin.tupoksi.destroy', $item->id) }}" 
              method="POST" class="flex-grow-1"
              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-danger w-100">
            <i class="fas fa-trash"></i> Hapus
          </button>
        </form>
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalTupoksi{{ $item->id }}" tabindex="-1" 
       aria-labelledby="modalTupoksiLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTupoksiLabel{{ $item->id }}">{{ $item->judul }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
          @if($item->file)
            <div class="mb-3">
              <iframe src="{{ asset('uploads/'.$item->file) }}" 
                      style="width: 100%; height: 70vh;"  
                      frameborder="0"></iframe>
            </div>
          @endif
          <div class="text-justify" style="word-break: break-word;">
            {!! $item->deskripsi !!}
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>

@empty
  <div class="alert alert-warning text-center">Belum ada data tupoksi.</div>
@endforelse
</div>
@endsection
