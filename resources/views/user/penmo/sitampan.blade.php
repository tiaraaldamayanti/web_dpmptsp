<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SiTampan</title>
    <link rel="stylesheet" href="{{ asset('css/penmo/sitampan.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
     @include('layouts.navbar')

    <div class="sitampan-container">
        <h2 class="sitampan-title">
            <span class="garis-kiri"></span>
            Sistem Informasi Pemetaan Potensi Andalan (SiTampan)<br>
            <span class="garis-kanan"></span>
        </h2>

        <div class="kategori-buttons">
            <button class="btn-kategori">Perdagangan</button>
            <button class="btn-kategori">Industri</button>
            <button class="btn-kategori">Wisata</button>
        </div>

        <div class="peta-container">
            <img src="{{ asset('img/peta-sitampan.png') }}" alt="Peta Potensi" class="peta-img">
        </div>
    </div>
</body>
</html>
