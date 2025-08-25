@extends('layouts.admin')

@section('title', 'Galeri - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Daftar Galeri</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    {{-- Kolom pencarian kecil --}}
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Foto
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="galeriTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 120px;">Foto</th>
                    <th>Judul</th>
                    <th>Tanggal</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeri as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('uploads/'.$item->foto) }}" 
                                     class="img-fluid rounded" style="max-height: 80px;">
                            @else
                                <img src="https://source.unsplash.com/120x80/?photo,place" 
                                     class="img-fluid rounded" style="max-height: 80px;">
                            @endif
                        </td>
                        <td class="text-start">{{ $item->judul }}</td>
                        <td class="text-start">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.galeri.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.galeri.destroy', $item->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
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
                        <td colspan="5" class="text-center text-muted">Belum ada data galeri.</td>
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
    const rows = document.querySelectorAll('#galeriTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
