@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.visi_misi.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Tambah Misi
        </a>
    </div>

    <h4 class="mb-3">Tambah Misi</h4>

    <div class="card p-4">
        <form action="{{ route('admin.misi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi Misi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" required></textarea>
            </div>
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.visi_misi.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
