@extends('layouts.admin')

@section('title', 'Regulasi - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Peraturan Perizinan yang Berlaku</h3>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- Left: Data per page -->
    <form method="GET" class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <label for="perPage" class="mb-0">Tampilkan:</label>
        <input type="number" name="perPage" id="perPage" 
               class="form-control form-control-sm" 
               value="{{ request('perPage', 10) }}" min="1" style="width: 80px;">
        <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
    </form>

    <!-- Right: Search & Tambah -->
    <div class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>
        <a href="{{ route('admin.regulasi.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Data
        </a>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="regulasiTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 10%; white-space: nowrap;">No</th>
                    <th>Tentang</th>
                    <th>Deskripsi Singkat</th>
                    <th>File</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($regulasi as $index => $item)
                    <tr>
                        <td>
                            {{ ($regulasi->currentPage() - 1) * $regulasi->perPage() + $index + 1 }}
                        </td>
                        <td class="text-start">{{ $item->tentang }}</td>
                        <td class="text-start">{!! \Illuminate\Support\Str::limit($item->deskripsi, 100, '...') !!}</td>

                        <td>
                            @if($item->file)
                                <a href="{{ asset('uploads/regulasi/'.$item->file) }}" 
                                   class="btn btn-success btn-sm" target="_blank" download>
                                   <i class="fas fa-download me-1"></i> Unduh
                                </a>
                            @else
                                <span class="text-muted">Tidak ada file</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <button type="button" class="btn btn-primary btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalRegulasi{{ $item->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('admin.regulasi.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.regulasi.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @include('layouts.konfirmasi.hapus')
                            </div>
                        </td>
                    </tr>

                    <!-- Modal Detail Regulasi -->
                    <div class="modal fade" id="modalRegulasi{{ $item->id }}" tabindex="-1" 
                         aria-labelledby="modalRegulasiLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalRegulasiLabel{{ $item->id }}">
                                        {{ $item->tentang }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                                    <div class="mb-3">{!! $item->deskripsi !!}</div>
                                    @if($item->file)
                                        <p><strong>File Regulasi:</strong></p>
                                        <iframe src="{{ asset('uploads/regulasi/'.$item->file) }}" 
                                                style="width:100%; height:400px;" frameborder="0"></iframe>
                                    @else
                                        <p class="text-muted">Tidak ada file terlampir.</p>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data regulasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $regulasi->withQueryString()->links() }}
</div>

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
