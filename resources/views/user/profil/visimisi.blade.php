<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi dan Misi</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/visimisi.css') }}">
</head>
<body>
<!-- Navbar -->
@include('layouts.navbar')

    <section class="visi-misi-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">
                VISI
            </h2>
            <span class="garis"></span>
        </div>
        <div class="visi-box">
            Memberikan Kemudahan Perizinan Bagi Masyarakat Kota Cimahi
        </div>

        <div class="judul-wrapper-misi">
            <span class="garis"></span>
            <h2 class="judul">
                MISI
            </h2>
            <span class="garis"></span>
        </div>
        <div class="misi-box">
            <ol>
                <li>Meningkatkan Kualitas Pelayanan Perizinan Dan Non Perizinan Secara Profesional</li>
                <li>Meningkatkan Kualitas Sumber Daya Manusia Pelayanan</li>
                <li>Penggunaan Sistem Informasi Dalam Mempercepat Pelayanan</li>
                <li>Mengelola Pengaduan Masyarakat Secara Responsif</li>
                <li>Menyediakan Sarana Dan Prasarana Yang Memadai</li>
            </ol>
        </div>
    </section>

<!--footer-->
@include('layouts.footer')

</body>
</html>
