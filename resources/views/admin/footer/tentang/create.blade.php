@extends('layouts.admin')

@section('title', 'Tambah Tentang Kami - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Tambah Tentang Kami</h2>
<div class="card p-3">
    <form action="{{ route('admin.tentang.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.tentang.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection