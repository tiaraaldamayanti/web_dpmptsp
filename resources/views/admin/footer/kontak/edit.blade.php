@extends('layouts.admin')

@section('title', 'Edit Kontak - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Edit Kontak</h2>

<div class="card p-3">
    <form action="{{ route('admin.kontak.update', $kontak->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Pilih Tipe --}}
        <div class="mb-3">
            <label class="form-label">Tipe</label>
            <select name="tipe" id="tipe" class="form-select" required>
                <option value="lokasi" {{ $kontak->tipe == 'lokasi' ? 'selected' : '' }}>Lokasi</option>
                <option value="telepon" {{ $kontak->tipe == 'telepon' ? 'selected' : '' }}>Telepon</option>
                <option value="web" {{ $kontak->tipe == 'web' ? 'selected' : '' }}>Website</option>
                <option value="email" {{ $kontak->tipe == 'email' ? 'selected' : '' }}>Email</option>
                <option value="jam" {{ $kontak->tipe == 'jam' ? 'selected' : '' }}>Jam Kerja</option>
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3 {{ $kontak->tipe == 'jam' ? 'd-none' : '' }}" id="deskripsi-group">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3">{{ $kontak->deskripsi }}</textarea>
        </div>

        {{-- Link Maps (khusus lokasi) --}}
        <div class="mb-3 {{ $kontak->tipe == 'lokasi' ? '' : 'd-none' }}" id="link-group">
            <label class="form-label">Link Maps</label>
            <input type="url" name="link" class="form-control" placeholder="https://maps.google.com/..." 
                   value="{{ $kontak->link }}" />
        </div>

        {{-- Input Jam (khusus jam kerja, pakai deskripsi biasa) --}}
        <div class="mb-3 {{ $kontak->tipe == 'jam' ? '' : 'd-none' }}" id="jam-group">
            <label class="form-label">Jam Kerja</label>
            <input type="text" name="jam" class="form-control" 
                placeholder="Contoh: Senin - Jumat, 08:00 - 16:00"
                value="{{ $kontak->deskripsi }}" />
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.kontak.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-warning btn-edit">Update</button>
        </div>
    </form>
    @include('layouts.konfirmasi.edit')
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    let editorInstance;
    let originalData = '';
    
    // Ambil data original dari textarea
    const originalTextarea = document.querySelector('#deskripsi');
    if (originalTextarea) {
        originalData = originalTextarea.value || '';
    }

    function initEditor() {
        ClassicEditor.create(document.querySelector('#deskripsi'))
            .then(editor => {
                editorInstance = editor;
                editor.setData(originalData);
            })
            .catch(error => console.error(error));
    }

    document.addEventListener("DOMContentLoaded", function() {
        const tipeSelect = document.getElementById('tipe');
        const deskripsiGroup = document.getElementById('deskripsi-group');
        const linkGroup = document.getElementById('link-group');
        const jamGroup = document.getElementById('jam-group');

        // Inisialisasi editor jika bukan tipe jam
        if (tipeSelect.value !== 'jam') {
            initEditor();
        }

        tipeSelect.addEventListener('change', function() {
            const selected = this.value;
            let currentData = originalData;

            // Ambil data dari editor sebelum destroy (jika ada)
            if (editorInstance) {
                currentData = editorInstance.getData();
                editorInstance.destroy().then(() => {
                    editorInstance = null;
                    
                    // Update originalData dengan data yang baru diinput
                    originalData = currentData;
                    
                    // Setelah destroy, tampilkan form yang sesuai
                    updateFormDisplay(selected);
                });
            } else {
                updateFormDisplay(selected);
            }
        });

        function updateFormDisplay(selected) {
            // Reset semua
            deskripsiGroup.classList.add('d-none');
            linkGroup.classList.add('d-none');
            jamGroup.classList.add('d-none');

            if (selected === 'lokasi') {
                deskripsiGroup.classList.remove('d-none');
                linkGroup.classList.remove('d-none');
                setTimeout(() => {
                    ClassicEditor.create(document.querySelector('#deskripsi'))
                        .then(editor => {
                            editorInstance = editor;
                            editor.setData(originalData);
                        });
                }, 100);
            } else if (selected === 'jam') {
                jamGroup.classList.remove('d-none');
                // Set nilai jam dari deskripsi yang ada
                document.querySelector('input[name="jam"]').value = originalData;
            } else if (selected) { // telepon, web, email
                deskripsiGroup.classList.remove('d-none');
                setTimeout(() => {
                    ClassicEditor.create(document.querySelector('#deskripsi'))
                        .then(editor => {
                            editorInstance = editor;
                            editor.setData(originalData);
                        });
                }, 100);
            }
        }
    });
</script>
@endsection