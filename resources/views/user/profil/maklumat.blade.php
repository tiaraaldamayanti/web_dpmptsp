<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAKLUMAT PELAYANAN</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/maklumat.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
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
        @if($maklumat && $maklumat->count())
            @php
                $item = $maklumat->last(); // ambil data terakhir dari admin
            @endphp

            @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
                <img src="{{ asset('uploads/'.$item->file) }}" 
                     alt="Maklumat Pelayanan DPMPTSP">
            @else
                <iframe src="{{ asset('uploads/'.$item->file) }}" 
                        style="width: 100%; height: 500px;" 
                        frameborder="0"></iframe>
            @endif
        @else
            <img src="img/maklumatpelayanan.png" alt="Maklumat Pelayanan DPMPTSP">
        @endif
    </div>
</section>

<!--footer-->
@include('layouts.footer')
</body>
</html>
