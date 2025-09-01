@extends('layouts.admin')

@section('title', 'Profil - Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
  <h2 class="mb-2 mb-sm-0">Profil Dinas</h2>
  <a href="{{ route('admin.profil.create') }}" class="btn btn-outline-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Profil
  </a>
</div>

{{-- Notifikasi sukses --}}
@if(session('success'))
  <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="row">
@forelse($profil as $item)
  <div class="col-lg-4 col-md-6 col-12 mb-4">
    <div class="card shadow-sm h-100">
      {{-- Thumbnail: gambar lebih diutamakan --}}
      @if($item->gambar)
        <img src="{{ asset('uploads/' . $item->gambar) }}" 
             class="card-img-top p-2 img-fluid" 
             alt="Gambar Profil"
             style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
      @elseif($item->file)
        @php
          $ext = strtolower(pathinfo($item->file, PATHINFO_EXTENSION));
        @endphp
        @if(in_array($ext, ['jpg','jpeg','png']))
          <img src="{{ asset('uploads/' . $item->file) }}" 
               class="card-img-top p-2 img-fluid" 
               alt="File Profil"
               style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
        @elseif($ext === 'pdf')
          <div class="d-flex align-items-center justify-content-center" 
               style="height: 200px; background-color: #f8f9fa;">
            <i class="fas fa-file-pdf fa-4x text-danger"></i>
          </div>
        @else
          <div class="d-flex align-items-center justify-content-center" 
               style="height: 200px; background-color: #f8f9fa;">
            <i class="fas fa-file-excel fa-4x text-success"></i>
          </div>
        @endif
      @endif

      <div class="card-body">
        <h6 class="card-title">{{ $item->judul }}</h6>
        <p class="card-text text-justify" style="font-size: 0.9rem; word-break: break-word;">
          {!! \Illuminate\Support\Str::limit($item->deskripsi, 100) !!}
        </p>
      </div>
      <div class="card-footer bg-white d-flex flex-wrap gap-2">
        <!-- Tombol Lihat -->
        <button type="button" class="btn btn-sm btn-primary flex-grow-1" 
                data-bs-toggle="modal" data-bs-target="#modalProfil{{ $item->id }}">
          <i class="fas fa-eye"></i> Lihat
        </button>
        <!-- Tombol Edit -->
        <a href="{{ route('admin.profil.edit', $item->id) }}" 
           class="btn btn-sm btn-success flex-grow-1">
          <i class="fas fa-edit"></i> Edit
        </a>
        <!-- Tombol Hapus -->
        <form action="{{ route('admin.profil.destroy', $item->id) }}" 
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

  <!-- Modal Detail -->
  <div class="modal fade" id="modalProfil{{ $item->id }}" tabindex="-1" 
       aria-labelledby="modalProfilLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalProfilLabel{{ $item->id }}">{{ $item->judul }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
          
          {{-- Gambar utama --}}
          @if($item->gambar)
            <div class="text-center mb-3">
              <img src="{{ asset('uploads/' . $item->gambar) }}" 
                   class="img-fluid rounded shadow-sm" 
                   alt="Gambar {{ $item->judul }}" 
                   style="max-height: 300px; object-fit: contain;">
            </div>
          @endif

          {{-- File tambahan --}}
          @if($item->file)
            @php
              $ext = strtolower(pathinfo($item->file, PATHINFO_EXTENSION));
            @endphp

            @if(in_array($ext, ['jpg','jpeg','png']))
              <div class="text-center mb-3">
                <img src="{{ asset('uploads/' . $item->file) }}" 
                     class="img-fluid rounded shadow-sm" 
                     alt="File {{ $item->judul }}" 
                     style="max-height: 300px; object-fit: contain;">
              </div>
            @elseif($ext === 'pdf')
              <div class="mb-3">
                <iframe src="{{ asset('uploads/' . $item->file) }}" 
                        width="100%" height="400px"></iframe>
              </div>
            @else
              <div class="mb-3 text-center">
                <a href="{{ asset('uploads/' . $item->file) }}" target="_blank" class="btn btn-outline-success">
                  <i class="fas fa-file-excel"></i> Download File Excel
                </a>
              </div>
            @endif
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
  <div class="alert alert-warning text-center">Belum ada data profil.</div>
@endforelse
</div>
@endsection
