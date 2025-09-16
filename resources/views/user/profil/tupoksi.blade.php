<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TUGAS POKOK DAN FUNGSI</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/tupoksi.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
    <!-- Navbar -->
    @include('layouts.navbar')

    <section class="tupoksi-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">TUGAS POKOK DAN FUNGSI</h2>
            <span class="garis"></span>
        </div>

        <div class="tupoksi-box">
            @if($tupoksi->count())
                @foreach($tupoksi as $item)
                    <div>
                        {!! $item->deskripsi !!}
                    </div>
                @endforeach

                <!-- Link tetap ada, membuka tab baru -->
                <p>
                    Berikut tupoksi dari DPMPTSP Kota Cimahi 
                    @if($tupoksi->first()->file)
                        <a href="{{ asset('uploads/'.$tupoksi->first()->file) }}" target="_blank" class="center-link">Klik di sini</a>
                    @else
                        <span class="text-muted">Belum ada file</span>
                    @endif
                </p>
            @else
                <div class="alert alert-warning text-center">Belum ada data tupoksi.</div>
            @endif
        </div>
    </section>

    <!-- Footer -->
    @include('layouts.footer')

</body>
</html>
