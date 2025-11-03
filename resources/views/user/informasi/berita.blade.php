<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BERITA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informasi/berita.css') }}">
</head>
<body>
@include('layouts.navbar')

<section class="berita-section">
    <div class="container">
        <!-- Judul -->
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">BERITA</h2>
            <span class="garis"></span>
        </div>

        <!-- Filter Bulan -->
        <div class="filter-wrapper">
            <form method="GET" action="{{ route('berita.index') }}" class="filter-form">
                <input type="month" name="month" class="filter-month"
                       value="{{ request('month') }}"
                       onchange="this.form.submit()">
            </form>
        </div>

        <!-- Row Berita Utama + Populer -->
        <div class="row-utama-populer">
            <!-- Berita Utama -->
            <div>
                @if($berita_utama)
                    <div class="card berita-card berita-utama">
                        @if($berita_utama->gambar)
                            <div class="berita-thumb mb-2">
                                <img src="{{ asset('uploads/berita/'.$berita_utama->gambar) }}" alt="{{ $berita_utama->judul }}">
                            </div>
                        @endif
                        <h4 class="berita-judul">{{ $berita_utama->judul }}</h4>
                        <p class="berita-tanggal">
                            <i class="fa-regular fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($berita_utama->tanggal)->translatedFormat('d F Y') }}
                        </p>
                        <p class="berita-desc">{{ Str::limit(strip_tags($berita_utama->isi), 180, '...') }}</p>
                        <button class="btn btn-primary info-trigger"
                                data-title="{{ $berita_utama->judul }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($berita_utama->tanggal)->translatedFormat('d F Y') }}"
                                data-body="{!! htmlspecialchars($berita_utama->isi) !!}"
                                data-gambar="{{ $berita_utama->gambar ? asset('uploads/berita/'.$berita_utama->gambar) : '' }}">
                                <a href="{{ route('berita.show', $berita_utama->id) }}" class="btn btn-primary">
                                    Baca Selengkapnya
                                </a>
                        </button>
                    </div>
                @else
                    <p style="font-size:1.1rem; color:#555; text-align:center;">Tidak ada berita utama untuk bulan ini.</p>
                @endif
            </div>

            <!-- Berita Populer -->
            @if($berita_utama)
            <div>
                <div class="populer-wrapper">
                    <h5><b>Paling Sering Dibaca</b></h5>
                    <div class="populer-grid">
                        @foreach($berita_populer as $populer)
                            <a href="{{ route('berita.show', $populer->id) }}" class="populer-card">
                                @if($populer->gambar)
                                    <img src="{{ asset('uploads/berita/'.$populer->gambar) }}" alt="{{ $populer->judul }}">
                                @endif
                                <div>
                                    <p>{{ Str::limit($populer->judul, 50) }}</p>
                                    <small>{{ \Carbon\Carbon::parse($populer->tanggal)->locale('id')->diffForHumans() }}</small>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Berita Lainnya (paginasi) -->
        <div class="row mt-4">
            @foreach($berita_lainnya as $item)
                <div class="col-md-4">
                    <div class="card berita-card">
                        @if($item->gambar)
                            <div class="berita-thumb mb-2">
                                <img src="{{ asset('uploads/berita/'.$item->gambar) }}" alt="{{ $item->judul }}">
                            </div>
                        @endif
                        <h5 class="berita-judul text-center">{{ $item->judul }}</h5>
                        <p class="berita-tanggal text-center">
                            <i class="fa-regular fa-calendar"></i>
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                        </p>
                        <p class="berita-desc">{{ Str::limit(strip_tags($item->isi), 100, '...') }}</p>
                        <button class="btn btn-primary info-trigger"
                                data-title="{{ $item->judul }}"
                                data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}"
                                data-body="{!! htmlspecialchars($item->isi) !!}"
                                data-gambar="{{ $item->gambar ? asset('uploads/berita/'.$item->gambar) : '' }}">
                                <a href="{{ route('berita.show', $item->id) }}" class="btn btn-primary">
                                    Baca Selengkapnya
                                </a>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Paginasi -->
        <div class="pagination-wrapper">
            {{ $berita_lainnya->links('vendor.pagination.bootstrap-5') }}
        </div>

    </div>
</section>

@include('layouts.footer')
</body>
</html>