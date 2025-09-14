@extends('layouts.admin')

@section('title', 'Tambah Tentang Kami - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Tambah Tentang Kami</h2>
<div class="card p-3">
    <form action="{{ route('admin.tentang.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi') }}</textarea>
            @error('deskripsi') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.tentang.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary btn-simpan">Simpan</button>
        </div>
    </form>
    @include('layouts.konfirmasi.tambah')
</div>

{{-- CKEditor (WYSIWYG) --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
let editor;

// Debug: Cek apakah CKEditor berhasil di-load
console.log('CKEditor script loaded');

ClassicEditor
    .create(document.querySelector('#deskripsi'))
    .then(newEditor => {
        editor = newEditor;
        console.log('CKEditor initialized successfully');
        
        // Method alternatif: gunakan updateSourceElement
        editor.model.document.on('change:data', () => {
            editor.updateSourceElement();
        });
    })
    .catch(error => {
        console.error('CKEditor error:', error);
    });

// Debug: Cek event submission
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const submitBtn = document.getElementById('submitBtn');
    
    console.log('DOM loaded, form:', form);
    console.log('Submit button:', submitBtn);
    
    // Method 1: Form submit event
    form.addEventListener('submit', function(e) {
        console.log('Form submit event triggered');
        
        if (editor) {
            console.log('Editor exists, updating data');
            const data = editor.getData();
            console.log('Editor data:', data);
            document.querySelector('#deskripsi').value = data;
            console.log('Textarea updated');
        } else {
            console.log('Editor not found!');
        }
        
        // Debug: Cek data form sebelum submit
        const formData = new FormData(form);
        console.log('Form data before submit:', Object.fromEntries(formData));
    });
    
    // Method 2: Button click event (backup)
    submitBtn.addEventListener('click', function(e) {
        console.log('Submit button clicked');
        
        if (editor) {
            console.log('Updating editor data via button click');
            document.querySelector('#deskripsi').value = editor.getData();
        }
    });
});
</script>

@endsection