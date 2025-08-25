<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRUKTUR ORGANISASI</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/struktur.css') }}">
</head>
<body>
<!-- Navbar -->
@include('layouts.navbar')

    <section class="struktur-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">
                STRUKTUR ORGANISASI
            </h2>
            <span class="garis"></span>
        </div>
        <div class="struktur-box">
            <img src="img/struktur.png" alt="Struktur Organisasi DPMPTSP">
        </div>
    </section>

<!--footer-->
@include('layouts.footer')

</body>
</html>
