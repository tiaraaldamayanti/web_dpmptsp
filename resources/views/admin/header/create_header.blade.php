@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.header.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Tambah Header
        </a>
    </div>

    <h4 class="mb-3">Tambah Header</h4>

    <div class="card p-4">
        <form action="{{ route('admin.header.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Dropdown Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul / Posisi Logo</label>
                <select name="judul" id="judul" class="form-select" required>
                    <option value="" disabled {{ old('judul') ? '' : 'selected' }}>Pilih posisi logo</option>
                    <option value="logo_kiri" {{ old('judul') == 'logo_kiri' ? 'selected' : '' }}>Logo Kiri</option>
                    <option value="logo_kanan" {{ old('judul') == 'logo_kanan' ? 'selected' : '' }}>Logo Kanan</option>
                </select>
            </div>

            {{-- Textarea Deskripsi --}}
            <div class="mb-3 {{ old('judul') == 'logo_kiri' ? '' : 'd-none' }}" id="deskripsi-wrapper">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            {{-- Upload File --}}
            <div class="mb-3">
                <label for="file" class="form-label">File (gambar)</label>
                <input type="file" name="file" id="file" class="form-control" accept="image/*">
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.header.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
            </div>
        </form>
        @include('layouts.konfirmasi.tambah')
    </div>
</div>

{{-- Script show/hide --}}
<script>
    document.getElementById('judul').addEventListener('change', function() {
        const deskripsiWrapper = document.getElementById('deskripsi-wrapper');
        if (this.value === 'logo_kiri') {
            deskripsiWrapper.classList.remove('d-none');
        } else {
            deskripsiWrapper.classList.add('d-none');
        }
    });
</script>

{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let deskripsiEditor;
        ClassicEditor
            .create(document.querySelector('#deskripsi'))
            .then(newEditor => {
                deskripsiEditor = newEditor;
                const form = document.querySelector('form');
                form.addEventListener('submit', function (e) {
                    const data = deskripsiEditor.getData();
                    if (document.getElementById('judul').value === 'logo_kiri' && data.trim() === '') {
                        e.preventDefault();
                        alert('Deskripsi wajib diisi jika memilih Logo Kiri!');
                        return false;
                    }
                    document.querySelector('#deskripsi').value = data;
                });
            })
            .catch(error => console.error(error));
    });
</script>
@endsection
