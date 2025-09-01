@extends('layouts.admin')

@section('title', 'Profil Saya')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: calc(100vh - 60px);">
    <div class="card p-3" style="max-width: 500px; width: 100%;">
        <h3 class="mb-3 text-center">Profil Saya</h3>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="text-center mb-3">
            @if($admin->photo)
                <img src="{{ asset('storage/' . $admin->photo) }}" 
                     alt="{{ $admin->name }}" class="rounded-circle" width="100" height="100">
            @else
                @php
                    $initial = strtoupper(substr($admin->name, 0, 1));
                @endphp
                <div style="width:100px; height:100px; border-radius:50%; background-color:#6c7a96; color:white; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:40px; margin:auto;">
                    {{ $initial }}
                </div>
            @endif
        </div>

        <p class="text-center"><strong>Nama:</strong> {{ $admin->name }}</p>
        <p class="text-center"><strong>Email:</strong> {{ $admin->email }}</p>

        <div class="text-center mt-2">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">Edit Profil</a>
        </div>
    </div>
</div>
@endsection
