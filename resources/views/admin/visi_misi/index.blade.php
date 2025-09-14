@extends('layouts.admin')

@section('title', 'Visi dan Misi - Admin DPMPTSP Cimahi')

@section('content')
<style>
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    /* Biar teks tidak melebar */
    td {
        white-space: normal !important;
        word-wrap: break-word;
        overflow-wrap: break-word;
        max-width: 500px; /* batas maksimum lebar teks */
    }
</style>

<h2 class="mb-4">Visi dan Misi</h2>

{{-- VISI --}}
<div class="card mb-4 p-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h5 class="mb-0">Visi</h5>
        <a href="{{ route('admin.visi.create') }}" class="btn btn-outline-secondary btn-sm mt-2 mt-sm-0">
            <i class="fas fa-plus me-1"></i> Tambah Visi
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
            @forelse($visi as $item)
                <tr>
                    <td class="align-middle">{!! $item->deskripsi !!}</td>
                    <td class="text-end" style="width: 120px; min-width: 120px;">
                        <a href="{{ route('admin.visi.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1 w-100">Edit</a>
                        <form action="{{ route('admin.visi.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-hapus mb-1 w-100" data-nama="{{ $item->judul }}">
                                    Hapus
                                </button>
                            </form>
                        @include('layouts.konfirmasi.hapus')
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">Belum ada visi</td></tr>
            @endforelse
        </table>
    </div>
</div>

{{-- MISI --}}
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <h5 class="mb-0">Misi</h5>
        <a href="{{ route('admin.misi.create') }}" class="btn btn-outline-secondary btn-sm mt-2 mt-sm-0">
            <i class="fas fa-plus me-1"></i> Tambah Misi
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0">
            @forelse($misi as $item)
                <tr>
                    <td class="align-middle">{!! $item->deskripsi !!}</td>
                    <td class="text-end" style="width: 120px; min-width: 120px;">
                        <a href="{{ route('admin.misi.edit', $item->id) }}" class="btn btn-warning btn-sm mb-1 w-100">Edit</a>
                        <form action="{{ route('admin.misi.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-hapus mb-1 w-100" data-nama="{{ $item->judul }}">
                                    Hapus
                                </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="2" class="text-center">Belum ada misi</td></tr>
            @endforelse
        </table>
    </div>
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
