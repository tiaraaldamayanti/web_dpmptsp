@extends('layouts.admin')

@section('title', 'ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Daftar ASN Teladan</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.asn_teladan.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Sertifikat
    </a>
</div>

@forelse($asnByYear as $tahun => $list)
    <div class="mb-5 p-3 border rounded bg-light">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Tahun {{ $tahun }}</h4>
            <span class="badge bg-primary">{{ count($list) }} Sertifikat</span>
        </div>

        <div class="row asn-row">
            @foreach($list as $item)
                <div class="col-lg-4 col-md-6 col-sm-6 col-12 mb-4">
                    <div class="card shadow-sm h-100 text-center">
                        <div class="p-2" style="background-color: #f8f9fa; height: 220px; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('uploads/'.$item->file) }}" 
                                 alt="Sertifikat" 
                                 class="img-fluid" 
                                 style="max-height: 200px; object-fit: contain;">
                        </div>

                        <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                <button type="button" class="btn btn-sm btn-primary"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalAsn{{ $item->id }}">
                                    <i class="fas fa-eye me-1"></i> Lihat
                                </button>

                                <a href="{{ route('admin.asn_teladan.edit', $item->id) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </a>

                                <form action="{{ route('admin.asn_teladan.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm btn-hapus" data-nama="{{ $item->judul }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @include('layouts.konfirmasi.hapus')
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade" id="modalAsn{{ $item->id }}" tabindex="-1" 
                     aria-labelledby="modalAsnLabel{{ $item->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width: 800px;">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalAsnLabel{{ $item->id }}">
                                    Sertifikat ASN Teladan - {{ $tahun }}
                                </h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body d-flex justify-content-center align-items-center p-3">
                                <img src="{{ asset('uploads/'.$item->file) }}" 
                                     class="img-fluid" 
                                     style="max-height: 55vh; object-fit: contain;"
                                     alt="Sertifikat ASN Teladan">
                            </div>
                            <div class="modal-footer">
                                <a href="{{ asset('uploads/'.$item->file) }}" 
                                   class="btn btn-outline-primary" 
                                   download="{{ $item->file }}">
                                    <i class="fas fa-download"></i> Unduh
                                </a>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@empty
    <div class="alert alert-warning">Belum ada data ASN Teladan.</div>
@endforelse

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    const filter = this.value.toLowerCase();
    document.querySelectorAll('.asn-row .col-lg-4').forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(filter) ? '' : 'none';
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
