@extends('layouts.admin')

@section('title', 'Sarana Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Sarana Pengaduan</h3>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- Tombol kembali -->
    <div>
        <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Pengaduan
        </a>
    </div>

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
            <a href="{{ route('admin.pengaduan.sarana.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        </div>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="saranaTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 30px;">No</th>
                    <th style="width: 100px;">Jenis</th>
                    <th style="width: 100px;">Deskripsi</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td>{{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <a href="{{ route('admin.pengaduan.sarana.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                   <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.pengaduan.sarana.destroy', $item->id) }}" method="POST" class="d-inline">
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
                @empty
                    <tr>
                        <td colspan="4" class="text-muted text-center">Belum ada sarana pengaduan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $data->withQueryString()->links() }}
</div>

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
