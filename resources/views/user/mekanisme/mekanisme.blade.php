<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pengaduan</title>
    <link rel="stylesheet" href="{{ asset('css/mekanisme/mekanisme.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
    @include('layouts.navbar')

    <div class="pengaduan-container">
        <div class="header-section">
            <h1 class="judul-pengaduan">HALAMAN PENGADUAN</h1>
        </div>

        <!-- Mekanisme -->
         <div class="nav-mekanisme">
            <span class="garis-kiri"></span>
            <span class="mekanisme-text">Mekanisme</span>
            <span class="garis-kanan"></span>
        </div>
        <div class="box">
            <div class="gambar-alur">
                <img src="{{ asset('img/mekanisme.png') }}" alt="Alur Pengaduan">
            </div>
        </div>

        <!-- Sarana Pengaduan -->
        <div class="nav-mekanisme">
            <span class="garis-kiri"></span>
            <span class="mekanisme-text">Sarana Pengaduan</span>
            <span class="garis-kanan"></span>
        </div>
        <div class="box">
            <div class="sarana-box">
                <p>Surat elektronik: dpmptsp@cimahikota.go.id</p>
                <p>Whatsapp: 082121374676 (Bid. Penanaman Modal)</p>
                <p>Whatsapp: 087812003030 (Bid. Pembangunan)</p>
                <p>Whatsapp: 082130122060 (Bid.Perekonomian)</p>
            </div>
        </div>

        <!-- Jangka Waktu Penyelesaian -->
         <div class="nav-mekanisme">
            <span class="garis-kiri"></span>
            <span class="mekanisme-text">Jangka Waktu Penyelesaian</span>
            <span class="garis-kanan"></span>
        </div>
        <div class="box">
            <div class="gambar-jangka-waktu">
                <img src="{{ asset('img/JangkaWaktu.png') }}" alt="Alur Jangka Waktu Penyelesaian">
            </div>
        </div>
    </div>
</body>
</html>
