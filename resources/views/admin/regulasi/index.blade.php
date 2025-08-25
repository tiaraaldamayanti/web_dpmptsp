@extends('layouts.admin')

@section('title', 'Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Peraturan Perizinan yang Berlaku</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    {{-- Kolom pencarian kecil --}}
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.regulasi.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Data
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="regulasiTable">
            <thead class="table-primary">
                <tr>
                    <th width="50">No</th>
                    <th>Tentang</th>
                    <th>Deskripsi</th>
                    <th>File</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($regulasi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-start">{{ $item->tentang }}</td>
                    <td class="text-start">{{ $item->deskripsi }}</td>
                    <td>
                        @if($item->file)
                            <a href="{{ asset('uploads/regulasi/'.$item->file) }}" 
                              class="btn btn-sm btn-success" download>
                              <i class="fas fa-download me-1"></i> Unduh
                            </a>
                        @else
                            <span class="text-muted">Tidak ada file</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('admin.regulasi.edit', $item->id) }}" 
                               class="btn btn-warning btn-sm">
                               <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.regulasi.destroy', $item->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                    <td colspan="5" class="text-center text-muted">
                        Belum ada data regulasi.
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
    const rows = document.querySelectorAll('#regulasiTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
