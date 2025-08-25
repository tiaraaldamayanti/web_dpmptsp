@extends('layouts.admin')

@section('title', 'Penghargaan - Dinas')

@section('content')
<h3 class="section-title mb-3">Daftar Penghargaan</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    <div class="d-flex align-items-center gap-2">
        {{-- Kolom pencarian kecil --}}
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>

        <a href="{{ route('admin.penghargaan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card p-3">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="penghargaanTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 120px;">Gambar</th>
                    <th>Judul</th>
                    <th style="width: 150px;">Tanggal</th>
                    <th>Deskripsi</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($penghargaan as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if(!empty($item->gambar))
                            <img src="{{ asset('uploads/penghargaan/'.$item->gambar) }}" 
                                 class="img-fluid rounded" style="max-height: 80px;">
                        @else
                            <span class="text-muted">Tidak ada</span>
                        @endif
                    </td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</td>
                    <td class="text-start">
                        {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 100, '...') }}
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('admin.penghargaan.edit', $item->id) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.penghargaan.destroy', $item->id) }}" 
                                  method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada data penghargaan.</td>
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
    const rows = document.querySelectorAll('#penghargaanTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
