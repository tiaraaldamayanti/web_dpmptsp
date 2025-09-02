@extends('layouts.admin')

@section('title', 'Edit Kontak - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Edit Kontak</h2>

<div class="card p-3">
    <form action="{{ route('admin.kontak.update', $kontak->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-select" required>
                <option value="lokasi" {{ $kontak->tipe == 'lokasi' ? 'selected' : '' }}>Lokasi</option>
                <option value="telepon" {{ $kontak->tipe == 'telepon' ? 'selected' : '' }}>Telepon</option>
                <option value="web" {{ $kontak->tipe == 'web' ? 'selected' : '' }}>Website</option>
                <option value="email" {{ $kontak->tipe == 'email' ? 'selected' : '' }}>Email</option>
                <option value="jam" {{ $kontak->tipe == 'jam' ? 'selected' : '' }}>Jam Kerja</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required>{{ $kontak->deskripsi }}</textarea>
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
@endsection
