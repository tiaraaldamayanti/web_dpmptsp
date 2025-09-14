@extends('layouts.admin')

@section('title', 'Header dan Hero - Admin DPMPTSP Cimahi')

@section('content')
<style>
    /* Tombol hover */
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    /* Tabel Header */
    .header-table th,
    .header-table td,
    .hero-table th,
    .hero-table td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 8px;
    }

    .header-table td.text-start,
    .hero-table td.text-start {
        text-align: left;
    }

    /* Styling untuk kolom judul dan deskripsi */
    .header-table .col-judul {
        width: 25%;
        max-width: 200px;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.4;
    }

    .header-table .col-deskripsi {
        width: 40%;
        max-width: 300px;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.4;
    }

    .header-table .col-gambar {
        width: 20%;
        min-width: 120px;
    }

    .header-table .col-aksi {
        width: 15%;
        min-width: 100px;
    }

    /* Hero table columns */
    .hero-table .col-judul {
        width: 50%;
        max-width: 400px;
        word-wrap: break-word;
        white-space: normal;
        line-height: 1.4;
    }

    .hero-table .col-gambar {
        width: 30%;
        min-width: 150px;
    }

    .hero-table .col-aksi {
        width: 20%;
        min-width: 120px;
    }

    .header-img,
    .hero-img {
        max-width: 120px;
        max-height: 70px;
        object-fit: contain;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 3px;
        background: #f9f9f9;
    }

    /* Styling untuk judul yang panjang */
    .title-text {
        font-weight: 600;
        font-size: 0.9rem;
        line-height: 1.3;
    }

    .desc-text {
        font-size: 0.85rem;
        color: #6c757d;
        line-height: 1.3;
    }

    /* Tombol aksi */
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

    /* Responsive design */
    @media (max-width: 992px) {
        .header-img,
        .hero-img {
            max-width: 100px;
            max-height: 60px;
        }
        
        .header-table .col-judul,
        .hero-table .col-judul {
            font-size: 0.85rem;
        }
        
        .desc-text {
            font-size: 0.8rem;
        }
    }

    @media (max-width: 768px) {
        .header-table th,
        .header-table td,
        .hero-table th,
        .hero-table td {
            padding: 8px 4px;
            font-size: 0.8rem;
        }
        
        .header-img,
        .hero-img {
            max-width: 80px;
            max-height: 50px;
        }
        
        .action-buttons .btn {
            font-size: 0.75rem;
            padding: 3px 6px;
        }
    }

    /* Table responsive wrapper */
    .table-responsive {
        border-radius: 0.375rem;
        border: 1px solid #dee2e6;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        font-size: 0.9rem;
    }
</style>

<h2 class="mb-4">Header dan Hero</h2>

{{-- HEADER --}}
<div class="card mb-4 p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Header</h5>
        <a href="{{ route('admin.header.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Header
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 header-table">
            <thead class="table-light">
                <tr>
                    <th class="col-judul">Judul</th>
                    <th class="col-deskripsi">Deskripsi</th>
                    <th class="col-gambar">Gambar</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($header as $item)
                    <tr>
                        <td class="text-start col-judul">
                            <span class="title-text">{{ $item->judul ?? '-' }}</span>
                        </td>
                        <td class="text-start col-deskripsi">
                            <span class="desc-text">{!! $item->deskripsi ?? '-' !!}</span>
                        </td>
                        <td class="col-gambar">
                            @if($item->file)
                                <img src="{{ asset('storage/'.$item->file) }}" class="header-img" alt="Header">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="col-aksi">
                            <div class="action-buttons">
                                <a href="{{ route('admin.header.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.header.destroy', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada Header</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- HERO --}}
<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Hero</h5>
        <a href="{{ route('admin.hero.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Hero
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 hero-table">
            <thead class="table-light">
                <tr>
                    <th class="col-judul">Judul</th>
                    <th class="col-gambar">Gambar</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hero as $item)
                    <tr>
                        <td class="text-start col-judul">
                            <span class="title-text">{{ $item->judul }}</span>
                        </td>
                        <td class="col-gambar">
                            @if($item->file)
                                <img src="{{ asset('storage/'.$item->file) }}" class="hero-img" alt="Hero">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="col-aksi">
                            <div class="action-buttons">
                                <a href="{{ route('admin.hero.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.hero.destroy', $item->id) }}" method="POST">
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
                        <td colspan="3" class="text-center text-muted py-4">Belum Ada Hero</td>
                    </tr>
                @endforelse
            </tbody>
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