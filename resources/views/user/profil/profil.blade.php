<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Dinas</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/profil.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
</head>
<body>

<!-- Navbar -->
@include('layouts.navbar')

    <div class="profil-dinas-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">
                PROFIL DINAS
            </h2>
            <span class="garis"></span>
        </div>

        <div class="profil-content">
            <div class="profil-image">
                <img src="{{ asset('img/maklumat.jpg') }}" alt="Profil Dinas"
                    onerror="this.src='https://via.placeholder.com/300x200/cccccc/ffffff?text=Profil+Image'">
            </div>

            <div class="profil-text-box">
                <p>
                    Salah satu tujuan pelaksanaan otonomi daerah adalah untuk meningkatkan kemandirian daerah sesuai amanat
                    Undang-Undang Nomor 23 Tahun 2014 tentang Pemerintahan Daerah. Kebijaksanaan otonomi daerah di bidang
                    pembangunan memberi keleluasaan kepada daerah untuk mengatur dan mengelola pembangunan di daerahnya
                    sendiri sesuai dengan kewenangannya, tanpa campur tangan dari Pemerintah Pusat. Namun, di sisi lain,
                    daerah dituntut untuk mampu mengatur dan mengelola daerahnya beserta segala potensinya secara optimal.
                </p>
                <div class="link-container">
                    <a href="profil/profil.blade.php" class="center-link">Klik di sini</a>
                </div>
            </div>
        </div>
    </div>

<!--footer-->
@include('layouts.footer')

</body>
</html>
