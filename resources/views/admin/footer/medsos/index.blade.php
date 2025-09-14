@extends('layouts.admin')

@section('title', 'Media Sosial - Admin DPMPTSP Cimahi')

@section('content')
<style>
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .medsos-table th,
    .medsos-table td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 8px;
    }

    .medsos-table td.text-start { text-align: left; }

    .medsos-table .col-tipe { width: 25%; font-weight: 500; }
    .medsos-table .col-link { width: 50%; word-break: break-all; color: #0d6efd; }
    .medsos-table .col-aksi { width: 25%; min-width: 120px; }

    .action-buttons { display: flex; flex-direction: column; gap: 4px; width: 100%; }
    .action-buttons .btn { font-size: 0.8rem; padding: 4px 8px; width: 100%; }

    @media (max-width: 768px) {
        .medsos-table th, .medsos-table td { font-size: 0.8rem; padding: 8px 4px; }
        .action-buttons .btn { font-size: 0.75rem; padding: 3px 6px; }
    }
</style>

<h2 class="mb-4">Media Sosial</h2>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Media Sosial</h5>
        <a href="{{ route('admin.medsos.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Media Sosial
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 medsos-table">
            <thead class="table-light">
                <tr>
                    <th class="col-tipe">Tipe Media</th>
                    <th class="col-link">Link</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($medsos as $item)
                    <tr>
                        <td class="col-tipe">{{ $item->tipe ?? '-' }}</td>
                        <td class="text-start col-link">
                            <a href="{{ $item->link }}" target="_blank">{{ $item->link }}</a>
                        </td>
                        <td class="col-aksi">
                            <div class="action-buttons">
                                <a href="{{ route('admin.medsos.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.medsos.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->tipe }}">
                                        Hapus
                                    </button>
                                </form>
                                @include('layouts.konfirmasi.hapus')
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada Media Sosial</td>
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
