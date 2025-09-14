@extends('layouts.admin')

@section('title', 'Kontak - Admin DPMPTSP Cimahi')

@section('content')
<style>
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }

    .kontak-table th,
    .kontak-table td {
        vertical-align: middle;
        text-align: center;
        padding: 12px 8px;
    }

    .kontak-table td.text-start {
        text-align: left;
    }

    .kontak-table .col-tipe { width: 20%; font-weight: 500; }
    .kontak-table .col-deskripsi { width: 55%; word-break: break-word; }
    .kontak-table .col-aksi { width: 25%; min-width: 120px; }

    .action-buttons {
        display: flex;
        flex-direction: column;
        gap: 4px;
        width: 100%;
    }

    .action-buttons .btn { font-size: 0.8rem; padding: 4px 8px; width: 100%; }

    @media (max-width: 768px) {
        .kontak-table th, .kontak-table td { font-size: 0.8rem; padding: 8px 4px; }
        .action-buttons .btn { font-size: 0.75rem; padding: 3px 6px; }
    }
</style>

<h2 class="mb-4">Kontak</h2>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Kontak</h5>
        <a href="{{ route('admin.kontak.create') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Kontak
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-sm mb-0 kontak-table">
            <thead class="table-light">
                <tr>
                    <th class="col-tipe">Tipe</th>
                    <th class="col-deskripsi">Deskripsi</th>
                    <th class="col-aksi">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kontak as $item)
                    <tr>
                        <td class="col-tipe">
                            @switch($item->tipe)
                                @case('lokasi') <i class="fas fa-map-marker-alt text-danger me-1"></i> Lokasi @break
                                @case('telepon') <i class="fas fa-phone-alt text-success me-1"></i> Telepon @break
                                @case('web') <i class="fas fa-globe text-primary me-1"></i> Website @break
                                @case('email') <i class="fas fa-envelope text-warning me-1"></i> Email @break
                                @case('jam') <i class="fas fa-clock text-info me-1"></i> Jam Kerja @break
                                @default {{ ucfirst($item->tipe) }}
                            @endswitch
                        </td>
                        <td class="text-start col-deskripsi">
                            {!! $item->deskripsi ?? '-' !!}
                            @if($item->tipe == 'lokasi' && $item->link)
                                <div class="alert alert-info mb-0 p-2">
                                    <strong>Link:</strong> 
                                    <a href="{{ $item->link }}" target="_blank">{{ $item->link }}</a>
                                </div>
                            @endif
                        </td>
                        <td class="col-aksi">
                            <div class="action-buttons">
                                <a href="{{ route('admin.kontak.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('admin.kontak.destroy', $item->id) }}" method="POST">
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
                        <td colspan="3" class="text-center text-muted py-4">Belum ada Kontak</td>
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
