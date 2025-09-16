@extends('layouts.admin')

@section('title', 'Galeri - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Daftar Galeri</h3>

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
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus me-1"></i> Tambah Foto
        </a>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="galeriTable">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Deskripsi Singkat</th>
                    <th>Admin</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($galeri as $index => $item)
                    <tr>
                        <td>{{ ($galeri->currentPage() - 1) * $galeri->perPage() + $index + 1 }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/'.$item->foto) }}" class="img-fluid rounded" style="max-height: 60px;">
                            @else
                                <img src="https://source.unsplash.com/120x80/?photo,place" class="img-fluid rounded" style="max-height: 60px;">
                            @endif
                        </td>
                        <td class="text-start">{{ $item->judul }}</td>
                        <td class="text-start">{!! \Illuminate\Support\Str::limit($item->deskripsi, 100, '...') !!}</td>
                        <td class="text-start">
                            Dibuat: {{ $item->creator->name ?? '-' }}
                            @if($item->created_at)
                                <br><small class="text-muted">{{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}</small>
                            @endif
                            <br>
                            Diedit: {{ $item->updater->name ?? '-' }}
                            @if($item->updated_at && $item->updated_by)
                                <br><small class="text-muted">{{ $item->updated_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}</small>
                            @endif
                            <br>
                            Dihapus: {{ $item->deleter->name ?? '-' }}
                            @if($item->deleted_at && $item->deleted_by)
                                <br><small class="text-muted">{{ $item->deleted_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }}</small>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                
                                <!-- Tombol lihat modal -->
                                <button type="button" class="btn btn-primary btn-sm" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalGaleri{{ $item->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>

                                <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @include('layouts.konfirmasi.hapus')

                                <form action="{{ route('admin.galeri.publish', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="btn btn-sm {{ $item->is_published ? 'btn-success' : 'btn-secondary' }}"
                                            title="{{ $item->is_published ? 'Unpublish' : 'Publish' }}">
                                        <i class="fas {{ $item->is_published ? 'fa-check' : 'fa-upload' }}"></i>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                    <!-- Modal lihat detail -->
                    <div class="modal fade" id="modalGaleri{{ $item->id }}" tabindex="-1" 
                         aria-labelledby="modalGaleriLabel{{ $item->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 600px;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalGaleriLabel{{ $item->id }}">
                                        {{ $item->judul }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body" style="max-height: 60vh; overflow-y: auto;">
                                    <p class="text-muted mb-2">
                                        <small><i class="fas fa-user"></i> 
                                            Dibuat oleh: {{ $item->creator->name ?? '-' }}
                                            @if($item->created_at)
                                                ({{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }})
                                            @endif
                                        </small><br>
                                        <small><i class="fas fa-edit"></i> 
                                            Diedit oleh: {{ $item->updater->name ?? '-' }}
                                            @if($item->updated_at && $item->updated_by)
                                                ({{ $item->updated_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }})
                                            @endif
                                        </small><br>
                                        <small><i class="fas fa-trash"></i> 
                                            Dihapus oleh: {{ $item->deleter->name ?? '-' }}
                                            @if($item->deleted_at && $item->deleted_by)
                                                ({{ $item->deleted_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') }})
                                            @endif
                                        </small>
                                    </p>

                                    @if($item->foto)
                                        <div class="mb-3 text-center">
                                            <img src="{{ asset('storage/' . $item->foto) }}" 
                                                 alt="Foto Galeri" 
                                                 class="img-fluid rounded shadow-sm">
                                        </div>
                                    @endif

                                    <div>{!! $item->deskripsi !!}</div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data galeri.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-center mt-3">
    {{ $galeri->withQueryString()->links() }}
</div>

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

