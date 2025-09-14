@extends('layouts.admin')

@section('title', 'Mekanisme Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Mekanisme Pengaduan</h3>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

    <!-- Tombol kembali -->
    <div>
        <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-outline-secondary btn-sm me-2">
            <i class="fas fa-arrow-left"></i> Kembali ke Pengaduan
        </a>
    </div>

    <!-- Bagian kanan: Tampilkan & Search & Tambah -->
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
            <a href="{{ route('admin.pengaduan.mekanisme.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Tambah
            </a>
        </div>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="mekanismeTable">
            <thead class="table-primary">
                <tr>
                    <th width="50">No</th>
                    <th width="200">File</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td>{{ ($data->currentPage() - 1) * $data->perPage() + $index + 1 }}</td>
                        <td>
                            @if(Str::endsWith(strtolower($item->file), ['.jpg','.jpeg','.png']))
                                <img src="{{ asset('storage/'.$item->file) }}" 
                                     alt="File Mekanisme" 
                                     class="img-fluid rounded" 
                                     style="max-height: 80px;">
                            @else
                                <span class="badge bg-info"><i class="fas fa-file-pdf"></i> PDF</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <!-- Tombol lihat modal -->
                                <button type="button" class="btn btn-primary btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalMekanisme{{ $item->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('admin.pengaduan.mekanisme.edit', $item->id) }}" 
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.pengaduan.mekanisme.destroy', $item->id)}}" method="POST" class="d-inline">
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

                    <!-- Modal Lihat File -->
                    <div class="modal fade" id="modalMekanisme{{ $item->id }}" tabindex="-1" 
                         aria-labelledby="modalMekanismeLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 900px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalMekanismeLabel{{ $item->id }}">
                                        Mekanisme Pengaduan
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    @if(Str::endsWith(strtolower($item->file), ['.jpg','.jpeg','.png']))
                                        <img src="{{ asset('storage/'.$item->file) }}" 
                                             class="img-fluid rounded" 
                                             style="max-height: 55vh;">
                                    @else
                                        <iframe src="{{ asset('storage/'.$item->file) }}" 
                                                style="width: 100%; height: 55vh;" frameborder="0"></iframe>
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
                        <td colspan="3" class="text-muted text-center">Belum ada mekanisme pengaduan</td>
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
    const rows = document.querySelectorAll('#mekanismeTable tbody tr');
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
