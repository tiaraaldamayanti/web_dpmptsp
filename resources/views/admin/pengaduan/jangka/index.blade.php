@extends('layouts.admin')

@section('title', 'Jangka Waktu Penyelesaian - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Jangka Waktu Penyelesaian</h3>

<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali ke Pengaduan
    </a>

    <div class="d-flex align-items-center gap-2">
        {{-- Kolom pencarian kecil --}}
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>

        <a href="{{ route('admin.pengaduan.jangka.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card p-3">
    @if (session('success'))
        <div class="alert alert-success py-2">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="jangkaTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 200px;">File</th>
                    <th style="width: 120px;">Aksi</th> {{-- Lebih kecil --}}
                </tr>
            </thead>
            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
                            <img src="{{ asset('storage/'.$item->file) }}" 
                                 alt="File Jangka Waktu" class="img-fluid rounded"
                                 style="max-height: 80px;">
                        @else
                            <a href="{{ asset('storage/'.$item->file) }}" 
                               target="_blank" class="btn btn-info btn-sm">
                               <i class="fas fa-file-pdf me-1"></i> Lihat
                            </a>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('admin.pengaduan.jangka.edit', $item->id) }}" 
                               class="btn btn-warning btn-sm">
                               <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pengaduan.jangka.destroy', $item->id) }}" 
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
                    <td colspan="3" class="text-center text-muted">
                        Belum ada jangka waktu penyelesaian
                    </td>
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
    const rows = document.querySelectorAll('#jangkaTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
