@extends('layouts.admin')

@section('title', 'Jenis Layanan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Manajemen Jenis Layanan</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    {{-- Kolom pencarian kecil --}}
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.jenis_layanan.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Data
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="layananTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px">No</th>
                    <th>Nama Jenis Layanan</th>
                    <th>Deskripsi</th>
                    <th style="width: 120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $item->nama }}</td>
                        <td class="text-start">{{ $item->deskripsi ?? '-' }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.jenis_layanan.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.jenis_layanan.destroy', $item->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada jenis layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Script pencarian sederhana --}}
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#layananTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
