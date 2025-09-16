<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PENGUMUMAN</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informasi/pengumuman.css') }}">
</head>
<body>
@include('layouts.navbar')

<section class="pengumuman-section">
    <div class="container">
        <!-- Judul -->
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">PENGUMUMAN</h2>
            <span class="garis"></span>
        </div>

        <!-- Filter Bulan -->
        <div class="filter-wrapper">
            <form method="GET" action="{{ route('pengumuman.index') }}" class="filter-form">
                <input type="month" name="month" class="filter-month"
                       value="{{ request('month') }}"
                       onchange="this.form.submit()">
            </form>
        </div>

        <!-- List Pengumuman -->
        <div class="row">
            @if($pengumuman->count())
                @foreach($pengumuman as $item)
                    <div class="col">
                        <div class="card pengumuman-card">
                            <div class="card-body">

                                {{-- Thumbnail Gambar --}}
                                @if($item->gambar)
                                    <div class="pengumuman-thumb mb-2">
                                        <img src="{{ asset('uploads/pengumuman/'.$item->gambar) }}" 
                                             alt="Gambar {{ $item->judul }}" 
                                             class="img-fluid rounded">
                                    </div>
                                @endif

                                <h5 class="pengumuman-judul text-center">
                                    <i class="fas fa-bullhorn"></i> {{ $item->judul }}
                                </h5>
                                <p class="pengumuman-tanggal text-center">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                </p>
                                <p class="pengumuman-desc">
                                    {{ Str::limit(strip_tags($item->isi), 120, '...') }}
                                </p>
                                <button class="btn btn-primary info-trigger"
                                        data-title="{{ $item->judul }}"
                                        data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}"
                                        data-body="{!! htmlspecialchars($item->isi) !!}"
                                        data-gambar="{{ $item->gambar ? asset('uploads/pengumuman/'.$item->gambar) : '' }}">
                                    Baca Selengkapnya
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pagination-wrapper">
                    {{ $pengumuman->links('vendor.pagination.bootstrap-5') }}
                </div>
            @else
                <p class="text-center text-muted">Belum ada pengumuman.</p>
            @endif
        </div>
    </div>
</section>

@include('layouts.footer')

<!-- Modal (sama dengan Blade 1, tapi gambar & teks di tengah) -->
<div id="infoModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3 id="infoModalLabel" class="text-center"></h3>
    <p id="infoModalTanggal" class="text-center"></p>
    <div id="infoModalGambar" class="mb-3 text-center"></div>
    <div id="infoModalBody"></div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const infoModal = document.getElementById('infoModal');
    const infoCloseBtn = infoModal.querySelector('.close');

    document.querySelectorAll('.info-trigger').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();

            const title = this.getAttribute('data-title');
            const tanggal = this.getAttribute('data-tanggal');
            const body = this.getAttribute('data-body');
            const gambar = this.getAttribute('data-gambar');

            document.getElementById('infoModalLabel').textContent = title || 'Judul tidak tersedia';
            document.getElementById('infoModalTanggal').textContent = tanggal || 'Tanggal tidak tersedia';
            document.getElementById('infoModalBody').innerHTML = body || 'Deskripsi tidak tersedia';

            const imageContainer = document.getElementById('infoModalGambar');
            if (gambar && gambar.trim() !== '') {
                imageContainer.innerHTML = `<img src="${gambar}" alt="${title}" class="modal-img">`;
                imageContainer.style.display = 'block';
            } else {
                imageContainer.innerHTML = '';
                imageContainer.style.display = 'none';
            }

            infoModal.style.display = 'block';
        });
    });

    infoCloseBtn.addEventListener('click', function() {
        infoModal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if (e.target === infoModal) {
            infoModal.style.display = 'none';
        }
    });
});
</script>
</body>
</html>
