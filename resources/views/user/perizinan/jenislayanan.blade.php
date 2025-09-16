<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jenis Layanan</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perizinan/jenislayanan.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navbar -->
    @include('layouts.navbar')

    <div class="judul-wrapper">
        <span class="garis"></span>
        <h2 class="judul">
            JENIS LAYANAN
        </h2>
        <span class="garis"></span>
    </div>

    <!-- Accordion -->
    <div class="container">
        @include('layouts.search')

        <div class="accordion">
            @forelse($layanan as $index => $item)
                <div class="accordion-item">
                    <button class="accordion-header">{{ $index + 1 }}. {{ $item->nama }}</button>
                    <div class="accordion-body">
                        {!! $item->deskripsi !!}
                    </div>
                </div>
            @empty
                <div class="accordion-item">
                    <button class="accordion-header">Belum ada jenis layanan</button>
                    <div class="accordion-body">
                        <p>Data layanan saat ini belum tersedia.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Footer -->
    @include('layouts.footer')

    <script>
        document.querySelectorAll('.accordion-header').forEach(btn => {
            btn.addEventListener('click', () => {
                btn.classList.toggle('active');
                const body = btn.nextElementSibling;
                if (body.style.display === 'block') {
                    body.style.display = 'none';
                } else {
                    body.style.display = 'block';
                }
            });
        });

        // Search
        const searchInput = document.getElementById('searchInput');
        const accordionItems = document.querySelectorAll('.accordion-item');
        const noResults = document.getElementById('noResults');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            let hasResults = false;

            accordionItems.forEach(item => {
                const header = item.querySelector('.accordion-header');
                const body = item.querySelector('.accordion-body');
                const headerText = header.textContent.toLowerCase();
                const bodyText = body.textContent.toLowerCase();

                if (searchTerm === '' || headerText.includes(searchTerm) || bodyText.includes(searchTerm)) {
                    item.style.display = '';
                    hasResults = true;
                } else {
                    item.style.display = 'none';
                }
            });

            noResults.style.display = hasResults ? 'none' : 'block';
        });

        // Clear search on escape key
        searchInput.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                this.value = '';
                this.dispatchEvent(new Event('input'));
            }
        });
    </script>

</body>
</html>
