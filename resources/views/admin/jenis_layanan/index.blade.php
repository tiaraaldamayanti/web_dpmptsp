@extends('layouts.admin')

@section('title', 'Jenis Layanan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Manajemen Jenis Layanan</h3>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- Left: Data per page -->
    <form method="GET" class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <label for="perPage" class="mb-0">Tampilkan:</label>
        <input type="number" name="perPage" id="perPage" class="form-control form-control-sm" 
               value="{{ request('perPage', 10) }}" min="1" style="width: 80px;">
        <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
    </form>

    <!-- Right: Search & Tambah -->
    <div class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>
        <a href="{{ route('admin.jenis_layanan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Data
        </a>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="layananTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px">No</th>
                    <th>Nama Jenis Layanan</th>
                    <th>Deskripsi</th>
                    <th >Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $index => $item)
                    <tr>
                        <td>{{ ($layanan->currentPage() - 1) * $layanan->perPage() + $index + 1 }}</td>
                        <td class="text-start">{{ $item->nama }}</td>
                        <td class="text-start">{!! \Illuminate\Support\Str::limit($item->deskripsi, 80, '...') !!}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <!-- Tombol lihat -->
                                <button type="button" 
                                        class="btn btn-primary btn-sm"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalLayanan{{ $item->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('admin.jenis_layanan.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.jenis_layanan.destroy', $item->id) }}" method="POST" class="d-inline">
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

                    <!-- Modal Lihat Deskripsi -->
                    <div class="modal fade" id="modalLayanan{{ $item->id }}" tabindex="-1" 
                         aria-labelledby="modalLayananLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalLayananLabel{{ $item->id }}">
                                        {{ $item->nama }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body" style="max-height: 50vh; overflow-y: auto;">
                                    <p class="text-justify" style="word-break: break-word;">
                                        {!! $item->deskripsi !!}
                                    </p>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada jenis layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $layanan->withQueryString()->links() }}
</div>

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
