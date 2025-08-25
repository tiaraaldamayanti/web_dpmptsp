<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAKLUMAT PELAYANAN</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/maklumat.css') }}">
</head>
<body>
<!-- Navbar -->
@include('layouts.navbar')

    <section class="maklumat-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">
                MAKLUMAT PELAYANAN
            </h2>
            <span class="garis"></span>
        </div>
        <div class="maklumat-box">
            <img src="img/maklumatpelayanan.png" alt="Maklumat Pelayanan DPMPTSP">
        </div>
    </section>

<!--footer-->
@include('layouts.footer')
</body>
</html>
