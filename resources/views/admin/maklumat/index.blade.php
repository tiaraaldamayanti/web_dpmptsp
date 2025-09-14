@extends('layouts.admin')

@section('title', 'Maklumat - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h2 class="mb-2 mb-sm-0">Maklumat</h2>
    <a href="{{ route('admin.maklumat.create') }}" class="btn btn-outline-primary btn-sm">
        <i class="fas fa-plus"></i> Tambah Data
    </a>
</div>

<div class="row">
    @forelse($maklumat as $item)
        <div class="col-lg-4 col-md-6 col-12 mb-4">
            <div class="card shadow-sm h-100 text-center">
                <!-- Preview -->
                <div class="p-2" style="background-color: #f8f9fa; height: 200px; display: flex; align-items: center; justify-content: center;">
                    @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
                        <img src="{{ asset('uploads/'.$item->file) }}" 
                             alt="Maklumat" 
                             class="img-fluid" 
                             style="max-height: 180px; object-fit: contain;">
                    @else
                        <i class="fas fa-file-pdf fa-3x text-danger"></i>
                    @endif
                </div>

                <!-- Tombol -->
                <div class="card-body d-flex justify-content-center gap-1 flex-wrap">
                    <!-- Lihat -->
                    <button type="button" class="btn btn-sm btn-primary"
                            data-bs-toggle="modal" 
                            data-bs-target="#modalMaklumat{{ $item->id }}">
                        <i class="fas fa-eye me-1"></i> Lihat
                    </button>

                    <!-- Edit -->
                    <a href="{{ route('admin.maklumat.edit', $item->id) }}" 
                       class="btn btn-sm btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>

                    <!-- Hapus -->
                    <form action="{{ route('admin.maklumat.destroy', $item->id) }}" method="POST" class="d-inline">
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
        <div class="modal fade" id="modalMaklumat{{ $item->id }}" tabindex="-1" 
             aria-labelledby="modalMaklumatLabel{{ $item->id }}" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalMaklumatLabel{{ $item->id }}">
                            Maklumat
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-flex justify-content-center align-items-center p-3">
                        @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
                            <img src="{{ asset('uploads/'.$item->file) }}" 
                                 class="img-fluid" 
                                 style="max-height: 55vh; object-fit: contain;"
                                 alt="Maklumat">
                        @else
                            <iframe src="{{ asset('uploads/'.$item->file) }}" 
                                    style="width: 100%; height: 70vh;" 
                                    frameborder="0"></iframe>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <a href="{{ asset('uploads/'.$item->file) }}" 
                           class="btn btn-outline-primary" 
                           download="{{ $item->file }}">
                            <i class="fas fa-download"></i> Unduh
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-warning text-center">
            Belum ada data Maklumat.
        </div>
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
