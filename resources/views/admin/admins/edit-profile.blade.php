@extends('layouts.admin')

@section('title', 'Edit Profil')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('admin.profile') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
        ← Kembali | Edit Profil
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-3" style="max-width: 500px; margin:auto;">
    <div class="text-center mb-3">
        @if($admin->photo)
            <img src="{{ asset('storage/' . $admin->photo) }}" 
                 alt="{{ $admin->name }}" 
                 class="rounded-circle" width="100" height="100">
        @else
            @php
                $initial = strtoupper(substr($admin->name, 0, 1));
            @endphp
            <div style="width:100px; height:100px; border-radius:50%; background-color:#6c7a96; color:white; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:40px; margin:auto;">
                {{ $initial }}
            </div>
        @endif
    </div>

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            <input type="text" name="name" id="name" class="form-control" 
                   value="{{ old('name', $admin->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" 
                   value="{{ old('email', $admin->email) }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Password <small>(Kosongkan jika tidak ingin diubah)</small>
            </label>
            <input type="password" name="password" id="password" class="form-control" placeholder="Minimal 6 karakter">
        </div>

        <div class="mb-3">
            <label for="photo" class="form-label">Foto Profil <small>(Opsional)</small></label>
            <input type="file" name="photo" id="photo" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary mt-2">Simpan Perubahan</button>
    </form>
</div>
@endsection
