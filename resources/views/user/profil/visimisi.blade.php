<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visi dan Misi</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/visimisi.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
<!-- Navbar -->
@include('layouts.navbar')

    <section class="visi-misi-section">
        {{-- VISI --}}
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">VISI</h2>
            <span class="garis"></span>
        </div>
        <div class="visi-box">
            @forelse($visi as $item)
                <p>{!! $item->deskripsi !!}</p>
            @empty
                <p class="text-center">Belum ada visi.</p>
            @endforelse
        </div>

        {{-- MISI --}}
        <div class="judul-wrapper-misi">
            <span class="garis"></span>
            <h2 class="judul">MISI</h2>
            <span class="garis"></span>
        </div>
        <div class="misi-box">
            <ol>
                @forelse($misi as $item)
                    <li>{!! $item->deskripsi !!}</li>
                @empty
                    <li>Belum ada misi.</li>
                @endforelse
            </ol>
        </div>
    </section>

<!--footer-->
@include('layouts.footer')

</body>
</html>
