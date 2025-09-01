@extends('layouts.admin')

@section('content')
<div class="container mt-4">

    {{-- Header navigasi --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('admin.visi_misi.index') }}" class="text-decoration-none fs-5">
            ← Kembali | Edit Visi
        </a>
    </div>

    <div class="card mx-auto" style="max-width: 440px; width: 100%;">
        <div class="card-header bg-primary text-white py-2">
            Form Edit Visi
        </div>
        <div class="card-body" style="max-height: 65vh; overflow-y: auto;">
            <form action="{{ route('admin.visi.update', $visi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi Visi</label>
                    <textarea name="deskripsi" id="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $visi->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.visi_misi.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .then(editor => {
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const data = editor.getData();
                if (data.trim() === '') {
                    e.preventDefault();
                    alert('Deskripsi Visi wajib diisi!');
                } else {
                    document.querySelector('#deskripsi').value = data;
                }
            });
        })
        .catch(error => console.error(error));
});
</script>
@endsection
