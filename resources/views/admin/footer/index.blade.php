@extends('layouts.admin')

@section('title', 'Footer - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Footer</h2>

<div class="card p-4">
    <div class="row g-4 text-center">

        {{-- Tentang Kami --}}
        <div class="col-md-4">
           <a href="{{ route('admin.tentang.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-network-wired fa-3x mb-3 text-primary"></i>
                    <h5 class="mt-2">Tentang Kami</h5>
                </div>
            </a>
        </div>

        {{-- Media Sosial --}}
        <div class="col-md-4">
            <a href="{{ route('admin.medsos.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-users fa-3x mb-3 text-success"></i>
                    <h5 class="mt-2">Media Sosial</h5>
                </div>
            </a>
        </div>

        {{-- Kontak --}}
        <div class="col-md-4">
            <a href="{{ route('admin.kontak.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-phone fa-3x mb-3 text-warning"></i>
                    <h5 class="mt-2">Kontak</h5>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
