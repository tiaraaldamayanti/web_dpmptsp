@extends('layouts.admin')

@section('title', 'Tautan - Admin')

@section('content')
<style>
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
    .tautan-table th,
    .tautan-table td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 8px;
    }
    .tautan-table td.text-start { text-align: left; }
    .tautan-table .col-judul { width: 30%; }
    .tautan-table .col-file { width: 20%; }
    .tautan-table .col-link { width: 30%; }
    .tautan-table .col-aksi { width: 20%; }
    .tautan-img {
        max-width: 80px;
        max-height: 60px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 3px;
        background: #f9f9f9;
    }
    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
    }
    .action-buttons .btn { font-size: 0.8rem; padding: 4px 8px; width: 100%; }
    .table-responsive { border-radius: 0.375rem; border: 1px solid #dee2e6; }
    .table thead th { background-color: #f8f9fa; border-bottom: 2px solid #dee2e6; font-weight: 600; font-size: 0.9rem; }
</style>

<h2 class="mb-4">Tautan</h2>

<div class="card shadow-sm p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Tautan</h5>
        <a href="{{ route('admin.tautan.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Tautan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 tautan-table">
            <thead class="table-light">
                <tr>
                    <th class="col-judul">Judul</th>
                    <th class="col-file">File</th>
                    <th class="col-link">Link</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tautans as $item)
                <tr>
                    <td class="text-start col-judul">{{ $item->judul }}</td>
                    <td class="col-file">
                        @if($item->file)
                            <img src="{{ asset('storage/'.$item->file) }}" class="tautan-img" alt="{{ $item->judul }}">
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="text-start col-link">
                        <a href="{{ $item->link }}" target="_blank">{{ $item->link }}</a>
                    </td>
                    <td class="col-aksi">
                        <div class="action-buttons">
                            <a href="{{ route('admin.tautan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('admin.tautan.destroy', $item->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
                                    Hapus
                                </button>
                            </form>
                            @include('layouts.konfirmasi.hapus')
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">Tidak ada data tautan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- SweetAlert2 --}}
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
