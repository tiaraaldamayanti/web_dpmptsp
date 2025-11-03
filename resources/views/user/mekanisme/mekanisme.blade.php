<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Pengaduan</title>
    <link rel="stylesheet" href="{{ asset('css/mekanisme/mekanisme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"> 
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
                @if($mekanisme->isNotEmpty())
                    @foreach($mekanisme as $item)
                        @if(Str::endsWith(strtolower($item->file), ['.jpg','.jpeg','.png']))
                            <img src="{{ asset('storage/'.$item->file) }}" alt="Alur Pengaduan">
                        @endif
                    @endforeach
                @else
                    <img src="{{ asset('img/mekanisme.png') }}" alt="Alur Pengaduan">
                @endif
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
                @forelse($sarana as $item)
                    <p>{{ $item->jenis }}: {{ $item->deskripsi }}</p>
                @empty
                    <p class="text-muted">Belum ada sarana pengaduan</p>
                @endforelse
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
                @forelse($jangka as $item)
                    @if(Str::endsWith(strtolower($item->file), ['.jpg','.jpeg','.png']))
                        <img src="{{ asset('storage/'.$item->file) }}" 
                             alt="Alur Jangka Waktu Penyelesaian" 
                             class="img-fluid rounded" 
                             style="max-height: 55vh;">
                    @else
                        <iframe src="{{ asset('storage/'.$item->file) }}" 
                                style="width: 100%; height: 55vh;" frameborder="0"></iframe>
                    @endif
                @empty
                    <img src="{{ asset('img/JangkaWaktu.png') }}" alt="Alur Jangka Waktu Penyelesaian">
                @endforelse
            </div>
        </div>
    </div>
     <footer class="footer-section">
    @include('layouts.footer')
</footer>
</body>
</html>
