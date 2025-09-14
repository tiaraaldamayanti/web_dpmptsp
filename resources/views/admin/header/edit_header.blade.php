@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.header.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Edit Header
        </a>
    </div>

    <h4 class="mb-3">Edit Header</h4>

    <div class="card p-4">
        <form action="{{ route('admin.header.update', $header->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Dropdown Judul --}}
            <div class="mb-3">
                <label for="judul" class="form-label">Judul / Posisi Logo</label>
                <select name="judul" id="judul" class="form-select" required>
                    <option value="" disabled>Pilih posisi logo</option>
                    <option value="logo_kiri" {{ old('judul', $header->judul) == 'logo_kiri' ? 'selected' : '' }}>Logo Kiri</option>
                    <option value="logo_kanan" {{ old('judul', $header->judul) == 'logo_kanan' ? 'selected' : '' }}>Logo Kanan</option>
                </select>
            </div>

            {{-- Textarea Deskripsi --}}
            <div class="mb-3 {{ old('judul', $header->judul) == 'logo_kiri' ? '' : 'd-none' }}" id="deskripsi-wrapper">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control">{{ old('deskripsi', $header->deskripsi) }}</textarea>
            </div>

            {{-- Upload File --}}
            <div class="mb-3">
                <label for="file" class="form-label">File (gambar)</label>
                <input type="file" name="file" id="file" class="form-control" accept="image/*">
                @if ($header->file)
                    <small class="d-block mt-2">Gambar saat ini:</small>
                    <img src="{{ asset('storage/'.$header->file) }}" alt="Header Image" 
                        class="img-thumbnail mt-1" style="max-height: 150px;">
                @endif
            </div>

            {{-- Tombol --}}
            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.header.index') }}" class="btn btn-secondary me-2">Kembali</a>
                <button type="submit" class="btn btn-warning btn-edit">Update</button>
            </div>
        </form>
        @include('layouts.konfirmasi.edit')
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
