<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penghargaan</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perizinan/penghargaan.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet"> 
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
            @forelse($penghargaan as $item)
                <div class="card">
                    <img src="{{ $item->gambar ? asset('uploads/penghargaan/'.$item->gambar) : asset('img/maklumat.jpg') }}" 
                         alt="{{ $item->judul }}">
                    <div class="card-content">
                        <div class="tanggal">
                            <i class="fa fa-calendar"></i>
                            <small>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</small>
                        </div>
                        <h3>{{ $item->judul }}</h3>
                        <p>{!! $item->deskripsi !!}</p>
                    </div>
                </div>
            @empty
                <p class="text-center text-muted">Belum ada data penghargaan.</p>
            @endforelse
        </div>
    </section>

    <!-- Footer -->
    @include('layouts.footer')

    <script>
        // search function tetap jalan
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('.card-container .card');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function () {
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

        searchInput.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    </script>
</body>
</html>
