@extends('layouts.admin')

@section('title', 'IKM - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Indeks Kepuasan Masyarakat (IKM)</h3>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <!-- Filter Per Page -->
    <form method="GET" class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <label for="perPage" class="mb-0">Tampilkan:</label>
        <input type="number" name="perPage" id="perPage" class="form-control form-control-sm"
               value="{{ request('perPage', 10) }}" min="1" style="width: 80px;">
        <button type="submit" class="btn btn-sm btn-primary">Terapkan</button>
    </form>

    <!-- Search + Tambah -->
    <div class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
        <div class="input-group input-group-sm" style="width: 200px;">
            <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
            <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
        </div>
        <a href="{{ route('admin.ikm.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah
        </a>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="ikmTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 10%;">No</th>
                    <th>Tahun</th>
                    <th>Nilai</th>
                    <th style="width: 20%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ikm as $index => $item)
                    <tr>
                        <td>{{ ($ikm->currentPage() - 1) * $ikm->perPage() + $index + 1 }}</td>
                        <td>{{ $item->tahun }}</td>
                        <td>{{ $item->nilai }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <a href="{{ route('admin.ikm.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.ikm.destroy', $item->id) }}" method="POST" class="d-inline">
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
                        <td colspan="4" class="text-center text-muted">Belum ada data IKM.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-3">
    {{ $ikm->withQueryString()->links() }}
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#ikmTable tbody tr');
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
