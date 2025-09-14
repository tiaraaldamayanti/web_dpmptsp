@extends('layouts.admin')

@section('title', 'Tambah Media Sosial - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Tambah Media Sosial</h2>
<div class="card p-3">
    <form action="{{ route('admin.medsos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tipe Media</label>
            <select name="tipe" class="form-control" required>
                <option value="" disabled selected>Pilih Media Sosial</option>
                <option value="Instagram" {{ old('tipe') == 'Instagram' ? 'selected' : '' }}>Instagram</option>
                <option value="Facebook" {{ old('tipe') == 'Facebook' ? 'selected' : '' }}>Facebook</option>
                <option value="Twitter" {{ old('tipe') == 'Twitter' ? 'selected' : '' }}>Twitter</option>
                <option value="YouTube" {{ old('tipe') == 'YouTube' ? 'selected' : '' }}>YouTube</option>
            </select>
            @error('tipe') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Link</label>
            <input type="url" name="link" class="form-control" value="{{ old('link') }}" required>
            @error('link') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.medsos.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        </div>
    </form>
    @include('layouts.konfirmasi.tambah')
</div>
@endsection
