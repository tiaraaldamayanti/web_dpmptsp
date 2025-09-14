@extends('layouts.admin')

@section('title', 'Edit Agenda - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.agenda.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
        ← Kembali | Edit Agenda
    </a>
</div>

<div class="card mx-auto form-card">
    <div class="card-header bg-primary text-white py-2">
        Form Edit Agenda
    </div>
    <div class="card-body" style="max-height: 70vh; overflow-y: auto;">
        <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Judul Agenda</label>
                <input type="text" name="judul" 
                       class="form-control @error('judul') is-invalid @enderror"
                       value="{{ old('judul', $agenda->judul) }}" required>
                @error('judul')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Agenda</label>
                <input type="date" name="tanggal" 
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', $agenda->tanggal) }}" required>
                @error('tanggal')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Isi Agenda</label>
                <textarea id="isiAgenda" name="isi" 
                          class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $agenda->isi) }}</textarea>
                @error('isi')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-warning btn-edit">Update</button>
                <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
        @include('layouts.konfirmasi.edit')
    </div>
</div>

{{-- CSS konsisten --}}
<style>
    .form-card {
        width: 100% !important;
        max-width: 440px !important; /* HP */
    }

    @media (min-width: 768px) {
        .form-card {
            max-width: 720px !important; /* Tablet */
        }
    }

    @media (min-width: 1200px) {
        .form-card {
            max-width: 1000px !important; /* Desktop */
        }
    }
</style>

{{-- CKEditor 5 --}}
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let editor;
        ClassicEditor
            .create(document.querySelector('#isiAgenda'))
            .then(newEditor => {
                editor = newEditor;
                const form = document.querySelector('form');
                form.addEventListener('submit', function (e) {
                    const data = editor.getData();
                    if (data.trim() === '') {
                        e.preventDefault();
                        alert('Isi agenda wajib diisi!');
                        return false;
                    }
                    document.querySelector('#isiAgenda').value = data;
                });
            })
            .catch(error => console.error(error));
    });
</script>
@endsection
