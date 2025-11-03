<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ARTIKEL</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informasi/artikel.css') }}">
</head>
<body>

    @include('layouts.navbar')

    <section class="artikel-section">
        <div class="container">

            <!-- Judul -->
            <div class="judul-wrapper">
                <span class="garis"></span>
                <h2 class="judul">ARTIKEL</h2>
                <span class="garis"></span>
            </div>

            <!-- Filter Bulan -->
            <div class="filter-wrapper">
                <form method="GET" action="{{ route('artikel.index') }}" class="filter-form">
                    <input type="month" name="month" class="filter-month"
                           value="{{ request('month') }}"
                           onchange="this.form.submit()">
                </form>
            </div>

            <!-- Row Artikel Utama + Populer -->
            <div class="row-utama-populer">

                <!-- Artikel Utama -->
                <div>
                    @if($artikel_utama)
                        <div class="card artikel-card artikel-utama">
                            @if($artikel_utama->gambar)
                                <div class="artikel-thumb mb-2">
                                    <img src="{{ asset('storage/'.$artikel_utama->gambar) }}" alt="{{ $artikel_utama->judul }}">
                                </div>
                            @endif
                            <h4 class="artikel-judul">{{ $artikel_utama->judul }}</h4>
                            <p class="artikel-tanggal">
                                <i class="fa-regular fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($artikel_utama->tanggal)->translatedFormat('d F Y') }}
                            </p>
                            <p class="artikel-desc">{{ Str::limit(strip_tags($artikel_utama->isi), 180, '...') }}</p>
                            <button class="btn btn-primary info-trigger"
                                    data-title="{{ $artikel_utama->judul }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($artikel_utama->tanggal)->translatedFormat('d F Y') }}"
                                    data-body="{!! htmlspecialchars($artikel_utama->isi) !!}"
                                    data-gambar="{{ $artikel_utama->gambar ? asset('uploads/artikel/'.$artikel_utama->gambar) : '' }}">
                                    <a href="{{ route('artikel.show', $artikel_utama->id) }}" class="btn btn-primary">
                                        Baca Selengkapnya
                                    </a>
                            </button>
                        </div>
                    @else
                        <p style="font-size:1.1rem; color:#555; text-align:center;">
                            Tidak ada artikel utama untuk bulan ini.
                        </p>
                    @endif
                </div>

                <!-- Artikel Populer -->
                @if($artikel_utama)
                    <div>
                        <div class="populer-wrapper">
                            <h5><b>Paling Sering Dibaca</b></h5>
                            <div class="populer-grid">
                                @foreach($artikel_populer as $populer)
                                    <a href="{{ route('artikel.show', $populer->id) }}" class="populer-card">
                                        @if($populer->gambar)
                                            <img src="{{ asset('storage/'.$populer->gambar) }}" alt="{{ $populer->judul }}">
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

            <!-- Artikel Lainnya (paginasi) -->
            <div class="row mt-4">
                @foreach($artikel_lainnya as $item)
                    <div class="col-md-4">
                        <div class="card artikel-card">
                            @if($item->gambar)
                                <div class="artikel-thumb mb-2">
                                    <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}">
                                </div>
                            @endif
                            <h5 class="artikel-judul text-center">{{ $item->judul }}</h5>
                            <p class="artikel-tanggal text-center">
                                <i class="fa-regular fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </p>
                            <p class="artikel-desc">{{ Str::limit(strip_tags($item->isi), 100, '...') }}</p>
                            <button class="btn btn-primary info-trigger"
                                    data-title="{{ $item->judul }}"
                                    data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}"
                                    data-body="{!! htmlspecialchars($item->isi) !!}"
                                    data-gambar="{{ $item->gambar ? asset('uploads/artikel/'.$item->gambar) : '' }}">
                                    <a href="{{ route('artikel.show', $item->id) }}" class="btn btn-primary">
                                        Baca Selengkapnya
                                    </a>
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Paginasi -->
            <div class="pagination-wrapper">
                {{ $artikel_lainnya->links('vendor.pagination.bootstrap-5') }}
            </div>

        </div>
    </section>

    @include('layouts.footer')

</body>
</html>