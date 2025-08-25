@extends('layouts.admin')

@section('title', 'ASN Teladan - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>ASN Teladan</h2>
  <a href="{{ route('admin.asn_teladan.create') }}" class="btn btn-outline-primary">
    <i class="fas fa-plus me-1"></i> Tambah Sertifikat
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@forelse($asnByYear as $tahun => $list)
<div class="mb-4">
  <h4 class="mb-3">Tahun {{ $tahun }}</h4>
  <div class="d-flex flex-wrap gap-3">
    @foreach($list as $item)
    <div class="card" style="width: 200px;">
      <img src="{{ asset('uploads/'.$item->file) }}" class="card-img-top" alt="Sertifikat">
      <div class="card-body text-center">
        <a href="{{ route('admin.asn_teladan.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
        <form action="{{ route('admin.asn_teladan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus sertifikat ini?')">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger">Hapus</button>
        </form>
      </div>
    </div>
    @endforeach
  </div>
</div>
@empty
<div class="alert alert-warning">Belum ada data ASN Teladan.</div>
@endforelse
@endsection
