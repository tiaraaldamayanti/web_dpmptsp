@extends('layouts.admin')

@section('title', 'Sejarah - Dinas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
  <h2 class="mb-2 mb-sm-0">Sejarah Dinas</h2>
  <a href="{{ route('admin.sejarah.create') }}" class="btn btn-outline-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Sejarah
  </a>
</div>

<div class="row">
@forelse($sejarah as $item)
  <div class="col-lg-4 col-md-6 col-12 mb-4">
    <div class="card shadow-sm h-100">
      @if($item->gambar)
        <img src="{{ asset('storage/' . $item->gambar) }}" 
             class="card-img-top p-2 img-fluid" 
             alt="Gambar Sejarah"
             style="height: 200px; object-fit: contain; background-color: #f8f9fa;">
      @endif
      <div class="card-body">
        <h6 class="card-title">{{ $item->judul }}</h6>
        <p class="card-text text-justify" style="font-size: 0.9rem; word-break: break-word;">
          {!! \Illuminate\Support\Str::limit($item->narasi, 100) !!}
        </p>
      </div>
      <div class="card-footer bg-white d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-sm btn-primary flex-grow-1" 
                data-bs-toggle="modal" data-bs-target="#modalSejarah{{ $item->id }}">
          <i class="fas fa-eye"></i> Lihat
        </button>
        <a href="{{ route('admin.sejarah.edit', $item->id) }}" 
           class="btn btn-sm btn-success flex-grow-1">
          <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('admin.sejarah.destroy', $item->id) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
              <i class="fas fa-trash"></i>
          </button>
      </form>
      @include('layouts.konfirmasi.hapus')
      </div>
    </div>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="modalSejarah{{ $item->id }}" tabindex="-1" 
       aria-labelledby="modalSejarahLabel{{ $item->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalSejarahLabel{{ $item->id }}">{{ $item->judul }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
          @if($item->gambar)
            <div class="text-center mb-3">
              <img src="{{ asset('storage/' . $item->gambar) }}" 
                   class="img-fluid rounded shadow-sm" 
                   alt="Gambar {{ $item->judul }}" 
                   style="max-height: 300px; object-fit: contain;">
            </div>
          @endif
          <div class="text-justify" style="word-break: break-word;">
            {!! $item->narasi !!} {{-- menampilkan HTML dari CKEditor --}}
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>
      </div>
    </div>
  </div>
@empty
  <div class="alert alert-warning text-center">Belum ada data sejarah.</div>
@endforelse
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: "{{ session('success') }}",
        confirmButtonColor: '#0d6efd'
    })
</script>
@endif

@if(session('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal',
        text: "{{ session('error') }}",
        confirmButtonColor: '#d33'
    })
</script>
@endif
@endsection
