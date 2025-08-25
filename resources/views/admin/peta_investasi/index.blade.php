@extends('layouts.admin')

@section('title', 'Peta Investasi - Admin DPMPTSP Cimahi')

@section('content')
<style>
    .map-box {
        height: 400px;
        border-radius: 8px;
        overflow: hidden;
    }
    .table-box {
        max-height: 400px;
        overflow-y: auto;
    }
    .btn-outline-secondary:hover {
        background-color: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
</style>

<h2 class="mb-4">Peta Investasi</h2>

<div class="row g-4">
    {{-- Kotak kiri: Peta --}}
    <div class="col-md-6">
        <div class="card p-3">
            <h5 class="mb-3">Preview Lokasi</h5>
            <div class="map-box bg-light">
                {{-- Embed map sementara, bisa diganti Google Maps atau Leaflet --}}
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.772821540848!2d107.54135181532642!3d-6.914744995007409!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e4017e7f6adf%3A0x13a4966ef8a5f5cb!2sCimahi!5e0!3m2!1sen!2sid!4v1617731039163!5m2!1sen!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
                </iframe>
            </div>
        </div>
    </div>

    {{-- Kotak kanan: Tabel --}}
    <div class="col-md-6">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Daftar Lokasi</h5>
                <a href="{{ route('admin.peta_investasi.create') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-plus me-1"></i> Tambah Lokasi
                </a>
            </div>

            <div class="table-box">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th style="width: 40px;">No</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Titik Koordinat</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lokasi as $key => $item)
                            <tr>
                                <td class="text-center">{{ $key+1 }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kategori }}</td>
                                <td>{{ $item->koordinat }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.peta_investasi.edit', $item->id) }}" 
                                       class="btn btn-warning btn-sm mb-1 w-100">Edit</a>
                                    <form method="POST" action="{{ route('admin.peta_investasi.destroy', $item->id) }}">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm w-100" onclick="return confirm('Yakin hapus lokasi ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada lokasi investasi</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
