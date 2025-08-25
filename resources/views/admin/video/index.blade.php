@extends('layouts.admin')

@section('title', 'Video - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Daftar Video</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    {{-- Kolom pencarian kecil --}}
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.video.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Video
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="card p-3" style="max-width: 100%; width: 100%;">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="videoTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th>Link YouTube</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($video as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="text-start">{{ $item->judul }}</td>
                        <td class="text-start">
                            {{ \Illuminate\Support\Str::limit(strip_tags($item->deskripsi), 100, '...') }}
                        </td>
                        <td class="text-start">
                            @if($item->link_youtube)
                                <a href="{{ $item->link_youtube }}" target="_blank" class="text-primary">
                                    {{ \Illuminate\Support\Str::limit($item->link_youtube, 30) }}
                                </a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap justify-content-center gap-1">
                                <a href="{{ route('admin.video.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.video.destroy', $item->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus video ini?')">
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
                        <td colspan="5" class="text-center text-muted">Belum ada data video.</td>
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
    const rows = document.querySelectorAll('#videoTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
