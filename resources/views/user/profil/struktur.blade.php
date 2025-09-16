<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STRUKTUR ORGANISASI</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/struktur.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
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
        @if($struktur && $struktur->count())
            {{-- Ambil data terbaru dari collection --}}
            @php
                $item = $struktur->last(); // bisa juga first() sesuai kebutuhan
            @endphp

            @if(Str::endsWith($item->file, ['.jpg','.jpeg','.png']))
                <img src="{{ asset('uploads/'.$item->file) }}" 
                     alt="Struktur Organisasi DPMPTSP">
            @else
                {{-- Jika file PDF, bisa tampilkan embed atau icon --}}
                <iframe src="{{ asset('uploads/'.$item->file) }}" 
                        style="width: 100%; height: 500px;" 
                        frameborder="0"></iframe>
            @endif
        @else
            <img src="img/struktur.png" alt="Struktur Organisasi DPMPTSP">
        @endif
    </div>
</section>

<!--footer-->
@include('layouts.footer')

</body>
</html>
