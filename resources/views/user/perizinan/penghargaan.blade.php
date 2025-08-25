<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penghargaan</title>
    <link rel="stylesheet" href="{{ asset('css/perizinan/penghargaan.css') }}">
</head>
<body>

<!-- Navbar -->
@include('layouts.navbar')

<section class="penghargaan-section">
    <div class="judul-wrapper">
        <span class="garis"></span>
        <h2 class="judul">
            PENGHARGAAN
        </h2>
        <span class="garis"></span>
    </div>

    @include('layouts.search')

    <div class="card-container">
        <!-- Card 1 -->
        <div class="card">
            <img src="{{ asset('img/maklumat.jpg') }}" alt="Penghargaan 1">
            <div class="card-content">
                <h3>DPMPTSP Raih Penghargaan Pelayanan Publik Terbaik 2024</h3>
                <p>Kementerian PANRB memberikan penghargaan kepada DPMPTSP Kota Cimahi atas inovasi pelayanan publik yang ramah dan efisien.</p>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="card">
            <img src="{{ asset('img/maklumat.jpg') }}" alt="Penghargaan 2">
            <div class="card-content">
                <h3>Zona Integritas WBK/WBBM</h3>
                <p>DPMPTSP Kota Cimahi berhasil masuk nominasi pembangunan Zona Integritas menuju WBK/WBBM tahun 2025.</p>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="card">
            <img src="{{ asset('img/maklumat.jpg') }}" alt="Penghargaan 3">
            <div class="card-content">
                <h3>Inovasi Digitalisasi Layanan</h3>
                <p>Aplikasi pelayanan online GoodBike mendapat apresiasi dari pemerintah provinsi Jawa Barat atas kemudahan akses layanan publik.</p>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="card">
            <img src="{{ asset('img/maklumat.jpg') }}" alt="Penghargaan 4">
            <div class="card-content">
                <h3>Penghargaan Transparansi Informasi</h3>
                <p>DPMPTSP Kota Cimahi meraih penghargaan sebagai OPD dengan keterbukaan informasi terbaik tingkat kota.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
@include('layouts.footer')

<script>
    // Ambil elemen
    const searchInput = document.getElementById('searchInput');
    const cards = document.querySelectorAll('.card-container .card');
    const noResults = document.getElementById('noResults');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        let hasResults = false;

        cards.forEach(card => {
            const title = card.querySelector('h3').textContent.toLowerCase();
            const content = card.querySelector('p').textContent.toLowerCase();

            if (searchTerm === '' || title.includes(searchTerm) || content.includes(searchTerm)) {
                card.style.display = '';
                hasResults = true;
            } else {
                card.style.display = 'none';
            }
        });

        if (noResults) {
            noResults.style.display = hasResults ? 'none' : 'block';
        }
    });

    // Clear search dengan ESC
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            this.value = '';
            this.dispatchEvent(new Event('input'));
        }
    });
</script>

</body>
</html>
