@extends('layouts.admin')

@section('title', 'Tambah Kontak - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Tambah Kontak</h2>

<div class="card p-3">
    <form action="{{ route('admin.kontak.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" class="form-select" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="lokasi">Lokasi</option>
                <option value="telepon">Telepon</option>
                <option value="web">Website</option>
                <option value="email">Email</option>
                <option value="jam">Jam Kerja</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="3" required></textarea>
        </div>
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
