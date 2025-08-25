@extends('layouts.admin')

@section('title', 'Sarana Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Sarana Pengaduan</h3>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Pengaduan
    </a>

    <div class="d-flex align-items-center gap-2">
        {{-- Kolom pencarian kecil dengan ikon --}}
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>

        <a href="{{ route('admin.pengaduan.sarana.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card p-3">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="saranaTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 150px;">Jenis</th>
                    <th>Deskripsi</th>
                    <th style="width: 120px;">Aksi</th> {{-- Lebih kecil --}}
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->jenis }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('admin.pengaduan.sarana.edit', $item->id) }}" 
                               class="btn btn-warning btn-sm">
                               <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pengaduan.sarana.destroy', $item->id) }}" 
                                  method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-muted text-center">Belum ada sarana pengaduan</td>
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
    const rows = document.querySelectorAll('#saranaTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
