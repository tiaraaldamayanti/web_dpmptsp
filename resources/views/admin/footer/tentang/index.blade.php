@extends('layouts.admin')

@section('title', 'Tentang Kami - Admin DPMPTSP Cimahi')

@section('content')
<style>
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .tentang-table th,
    .tentang-table td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 8px;
        word-wrap: break-word;
    }

    .tentang-table td.text-start { text-align: left; }

    .tentang-table .col-deskripsi {
        width: 75%;
        max-width: 75%;
        text-align: left;
        white-space: normal;
        word-break: break-word;
    }

    .tentang-table .col-aksi {
        width: 25%;
        min-width: 120px;
    }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
    }

    .action-buttons .btn {
        font-size: 0.8rem;
        padding: 4px 8px;
        width: 100%;
    }

    @media (max-width: 768px) {
        .tentang-table th, .tentang-table td {
            font-size: 0.8rem;
            padding: 8px 4px;
        }
        .action-buttons .btn {
            font-size: 0.75rem;
            padding: 3px 6px;
        }
    }
</style>

<h2 class="mb-4">Tentang Kami</h2>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Daftar Tentang Kami</h5>
        <a href="{{ route('admin.tentang.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Tentang Kami
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 tentang-table">
            <thead class="table-light">
                <tr>
                    <th class="col-deskripsi">Deskripsi</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tentang as $item)
                    <tr>
                        <td class="text-start col-deskripsi">{!! $item->deskripsi ?? '-' !!}</td>
                        <td class="col-aksi">
                            <div class="action-buttons">
                                <a href="{{ route('admin.tentang.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.tentang.destroy', $item->id) }}" method="POST">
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
                        <td colspan="2" class="text-center text-muted py-4">Belum ada data Tentang Kami</td>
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
