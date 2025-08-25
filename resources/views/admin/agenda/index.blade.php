@extends('layouts.admin')

@section('title', 'Data Agenda - Admin DPMPTSP Cimahi')

@section('content')
<h3 class="section-title mb-3">Data Agenda</h3>

<div class="d-flex justify-content-end align-items-center mb-3">
    {{-- Kolom pencarian kecil --}}
    <div class="input-group input-group-sm me-2" style="width: 200px;">
        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
        <input type="text" id="searchInput" class="form-control" placeholder="Cari...">
    </div>

    <a href="{{ route('admin.agenda.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus me-1"></i> Tambah Agenda
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center" id="agendaTable">
            <thead class="table-primary">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th style="width: 150px;">Tanggal</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($agendas as $agenda)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start">{{ $agenda->judul }}</td>
                        <td class="text-start">{{ \Illuminate\Support\Str::limit(strip_tags($agenda->isi), 80, '...') }}</td>
                        <td>{{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('admin.agenda.edit', $agenda->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.agenda.destroy', $agenda->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data agenda.</td>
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
    const rows = document.querySelectorAll('#agendaTable tbody tr');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>
@endsection
