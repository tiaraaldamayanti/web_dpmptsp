@extends('layouts.admin')

@section('title', 'Pengaduan - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Pengaduan</h2>

<div class="card p-4">
    <div class="row g-4 text-center">

        <!-- Mekanisme Pengaduan -->
        <div class="col-md-4">
            <a href="{{ route('admin.pengaduan.mekanisme.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-project-diagram fa-3x mb-3 text-primary"></i>
                    <h5 class="mt-2">Mekanisme Pengaduan</h5>
                </div>
            </a>
        </div>

        <!-- Sarana Pengaduan -->
        <div class="col-md-4">
            <a href="{{ route('admin.pengaduan.sarana.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-bullhorn fa-3x mb-3 text-success"></i>
                    <h5 class="mt-2">Sarana Pengaduan</h5>
                </div>
            </a>
        </div>

        <!-- Jangka Waktu Penyelesaian -->
        <div class="col-md-4">
            <a href="{{ route('admin.pengaduan.jangka.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm p-4 h-100 d-flex flex-column align-items-center justify-content-center">
                    <i class="fas fa-clock fa-3x mb-3 text-warning"></i>
                    <h5 class="mt-2">Jangka Waktu Penyelesaian</h5>
                </div>
            </a>
        </div>

    </div>
</div>
@endsection
