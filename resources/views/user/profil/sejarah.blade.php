<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
        <link rel="stylesheet" href="{{ asset('css/profil/sejarah.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
<!-- Navbar -->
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
    Memberikan Kemudahan Perizinan Bagi Masyarakat Kota Cimahi
</div>

<!--footer-->
@include('layouts.footer')
</body>
</html>