@extends('layouts.admin')

@section('title', 'Struktur Organisasi - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Struktur Organisasi</h2>
  <a href="{{ route('admin.struktur.create') }}" class="btn btn-outline-primary">
    <i class="fas fa-plus me-1"></i> Tambah Data
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-3">
  @forelse($struktur as $item)
    <div class="col-md-4">
      <div class="card h-100 text-center">
        @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
          <img src="{{ asset('uploads/'.$item->file) }}" class="card-img-top" alt="Struktur Organisasi">
        @else
          <embed src="{{ asset('uploads/'.$item->file) }}" type="application/pdf" width="100%" height="200px"/>
        @endif
        <div class="card-body">
          <a href="{{ route('admin.struktur.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('admin.struktur.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger">Hapus</button>
          </form>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-warning text-center">Belum ada data Struktur Organisasi.</div>
    </div>
  @endforelse
</div>
@endsection
