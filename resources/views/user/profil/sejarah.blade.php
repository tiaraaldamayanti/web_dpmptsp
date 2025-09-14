<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejarah - DPMPTSP Cimahi</title>
    <link rel="stylesheet" href="{{ asset('css/profil/sejarah.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
@include('layouts.navbar')

<div class="header-container">
    <div class="header-left">
        <img src="../img/gedung_mpp.png" alt="Gedung MPP">
    </div>

    <div class="header-title">
        <h1>SEJARAH</h1>
    </div>

    <div class="header-right">
        <img src="../img/logo_dpmptsp.png" alt="Logo DPMPTSP Cimahi">
    </div>
</div>

<div class="sejarah-box">
    @php
        $sejarah = $sejarah ?? \App\Models\Sejarah::select('id','narasi','created_at')->latest()->get();
    @endphp

    @forelse($sejarah as $item)
        <div class="sejarah-item" style="margin-bottom: 1.5rem;">
            <h3 style="margin-bottom: .5rem;">{{ $item->judul }}</h3>
            <div style="text-align: justify;">
                {!! $item->narasi !!}
            </div>
        </div>
        <hr>
    @empty
        <p class="text-center">Belum ada data sejarah.</p>
    @endforelse
</div>

@include('layouts.footer')
</body>
</html>
