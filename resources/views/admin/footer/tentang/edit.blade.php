@extends('layouts.admin')

@section('title', 'Edit Tentang Kami - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Edit Tentang Kami</h2>
<div class="card p-3">
    <form action="{{ route('admin.tentang.update', $tentang->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi" id="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $tentang->deskripsi) }}</textarea>
            @error('deskripsi') 
                <small class="text-danger">{{ $message }}</small> 
            @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.tentang.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-warning btn-edit">Update</button>
        </div>
    </form>
    @include('layouts.konfirmasi.edit')
</div>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#deskripsi'))
        .catch(error => {
            console.error(error);
        });
</script>
@endsection
