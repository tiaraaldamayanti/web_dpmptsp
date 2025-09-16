<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GALERI FOTO</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}"> 
    <link rel="stylesheet" href="{{ asset('css/informasi/galeri.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
    @include('layouts.navbar')

    <section class="galeri-section">
        <div class="container">
            <!-- Judul -->
            <div class="judul-wrapper">
                <span class="garis"></span>
                <h2 class="judul">GALERI FOTO</h2>
                <span class="garis"></span>
            </div>

            <!-- Filter Bulan -->
            <div class="filter-wrapper" style="text-align:right; margin-bottom:20px;">
                <form method="GET" action="{{ route('galeri.index') }}" class="filter-form">
                    <input type="month" name="month" class="filter-month"
                           value="{{ request('month') }}"
                           onchange="this.form.submit()">
                </form>
            </div>

            <!-- Gallery Grid -->
            <div class="justified-gallery">
                @if($galeri->count())
                    @foreach($galeri as $index => $item)
                        <div class="justified-item" data-index="{{ $index }}">
                            <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/no-image.png') }}" 
                                 alt="{{ $item->judul }}">
                            <div class="caption-container">
                                <div class="caption">{{ $item->judul }}</div>
                                <div class="date">
                                    {{ $item->created_at ? $item->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-center text-muted" style="width:100%; margin-top:50px; font-size:18px;">
                        Tidak ada foto untuk bulan ini.
                    </p>
                @endif
            </div>

            <!-- Modal Popup -->
            <div id="imageModal" class="modal">
                <span class="close" onclick="closeModal()">&times;</span>
                <div class="modal-content">
                    <button class="nav-btn prev" onclick="changeSlide(-1)">&#10094;</button>
                    <img id="modalImg" src="" alt="">
                    <button class="nav-btn next" onclick="changeSlide(1)">&#10095;</button>
                </div>
                <div class="modal-caption">
                    <h3 id="modalTitle"></h3>
                    <p id="modalDate"></p>
                </div>
            </div>

            <!-- Hidden data for JS -->
            <div id="galeri-data" style="display:none;">
                @foreach($galeri as $item)
                    <div class="galeri-item-data" 
                         data-foto="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/no-image.png') }}"
                         data-judul="{{ $item->judul }}"
                         data-tanggal="{{ $item->created_at ? $item->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}">
                    </div>
                @endforeach
            </div>

            <!-- Paginasi -->
            <div class="pagination-wrapper">
                {{ $galeri->links('vendor.pagination.bootstrap-5') }}
            </div>
        </div>
    </section>

    @include('layouts.footer')

    <script>
        // Modal JS (sama seperti sebelumnya)
        let currentSlide = 0;
        let galeriData = [];

        document.addEventListener('DOMContentLoaded', function() {
            const dataElements = document.querySelectorAll('.galeri-item-data');
            galeriData = Array.from(dataElements).map(el => ({
                foto: el.getAttribute('data-foto'),
                judul: el.getAttribute('data-judul'),
                tanggal: el.getAttribute('data-tanggal')
            }));

            document.querySelectorAll('.justified-item').forEach(item => {
                item.addEventListener('click', function() {
                    const index = parseInt(this.dataset.index);
                    openModal(index);
                });
            });
        });

        function openModal(index) {
            currentSlide = index;
            document.getElementById('imageModal').style.display = 'flex';
            updateModalContent();
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function changeSlide(direction) {
            currentSlide += direction;
            if (currentSlide >= galeriData.length) currentSlide = 0;
            if (currentSlide < 0) currentSlide = galeriData.length - 1;
            updateModalContent();
        }

        function updateModalContent() {
            const current = galeriData[currentSlide];
            document.getElementById('modalImg').src = current.foto;
            document.getElementById('modalTitle').textContent = current.judul;
            document.getElementById('modalDate').textContent = current.tanggal;
        }

        window.onclick = function(event) {
            if (event.target == document.getElementById('imageModal')) closeModal();
        }

        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('imageModal');
            if (modal.style.display === 'flex') {
                if (event.key === 'ArrowLeft') changeSlide(-1);
                else if (event.key === 'ArrowRight') changeSlide(1);
                else if (event.key === 'Escape') closeModal();
            }
        });
    </script>
</body>
</html>