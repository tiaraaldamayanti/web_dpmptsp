@extends('layouts.admin')

@section('title', 'Tambah Kontak - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Tambah Kontak</h2>

<div class="card p-3">
    <form action="{{ route('admin.kontak.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" id="tipe" class="form-select" required>   
                <option value="">-- Pilih Tipe --</option>
                <option value="lokasi">Lokasi</option>
                <option value="telepon">Telepon</option>
                <option value="web">Website</option>
                <option value="email">Email</option>
                <option value="jam">Jam Kerja</option>
            </select>
        </div>

        {{-- Deskripsi (Hidden by default) --}}
        <div class="mb-3 d-none" id="deskripsi-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"></textarea>
        </div>

        {{-- Input Link Maps (hanya tampil kalau tipe = lokasi) --}}
        <div class="mb-3 d-none" id="link-group">
            <label class="form-label">Link Maps</label>
            <input type="url" name="link" class="form-control" placeholder="https://maps.google.com/..." />
        </div>

        {{-- Input Jam (hanya tampil kalau tipe = jam) --}}
        <div class="mb-3 d-none" id="jam-group">
            <label class="form-label">Jam Kerja</label>
            <input type="text" name="jam" class="form-control" 
            placeholder="Contoh: Senin - Jumat, 08:00 - 16:00" />
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
           <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        </div>
    </form>
    @include('layouts.konfirmasi.tambah')
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    let editorInstance;

    function initEditor() {
        ClassicEditor.create(document.querySelector('#deskripsi'))
            .then(editor => {
                editorInstance = editor;
            })
            .catch(error => {
                console.error(error);
            });
    }

    document.addEventListener("DOMContentLoaded", function() {
        const tipeSelect = document.getElementById('tipe');
        const deskripsiGroup = document.getElementById('deskripsi-group');
        const linkGroup = document.getElementById('link-group');
        const jamGroup = document.getElementById('jam-group');

        tipeSelect.addEventListener('change', function() {
            const selected = this.value;

            // Reset semua
            deskripsiGroup.classList.add('d-none');
            linkGroup.classList.add('d-none');
            jamGroup.classList.add('d-none');

            // Destroy editor jika ada
            if (editorInstance) {
                editorInstance.destroy().then(() => {
                    editorInstance = null;
                });
            }

            // Tampilkan sesuai pilihan
            if (selected === 'lokasi') {
                deskripsiGroup.classList.remove('d-none');
                linkGroup.classList.remove('d-none');
                setTimeout(() => initEditor(), 100);
            } else if (selected === 'jam') {
                jamGroup.classList.remove('d-none');
            } else if (selected) { // telepon, web, email
                deskripsiGroup.classList.remove('d-none');
                setTimeout(() => initEditor(), 100);
            }
        });
    });
</script>
@endsection