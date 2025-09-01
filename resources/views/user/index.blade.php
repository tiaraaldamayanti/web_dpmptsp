@php
    $galeriJs = \App\Models\Galeri::latest()->get();
@endphp
@php
    $galeri = \App\Models\Galeri::latest()->get();
@endphp
@php
    // Video Kegiatan
    use App\Models\Video;

    if (!isset($videos)) {
        $videos = Video::latest()->get();
    }

    function getYoutubeId($url) {
        preg_match(
            '/(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|embed)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
            $url,
            $matches
        );
        return $matches[1] ?? null;
    }

    //Berita
    $berita = \App\Models\Berita::latest()->take(8)->get();

    //Artikel
    $artikel = \App\Models\Artikel::latest()->take(8)->get();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dinas Penanaman Modal dan Pelayananan Terpadu Satu Pintu</title>

  <link rel="stylesheet" href="{{ asset('css/index.css') }}">
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <!-- font googleapis css -->
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans&display=swap" rel="stylesheet">

</head>

<body>

  <!-- Navbar -->
  @include('layouts.navbar')

  <!-- Popup -->
<div id="infoModal" class="popup">
  <div class="popup-content">
    <div class="popup-header">
      <i class="fas fa-info-circle"></i>
      <h3>PENGUMUMAN</h3>
      <span class="popup-close">&times;</span>
    </div>
    <div class="popup-body">
      <img src="{{ asset('img/maklumat.jpg') }}" alt="Promo" class="popup-img">
    </div>
  </div>
</div>

  <!-- Hero Section -->
  <section class="hero">
    <img id="hero-image" src="{{ asset('img/1.png') }}" alt="Hero Image">
    <div class="hero-fallback">
      <h1>Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</h1>
      <p>Kota Cimahi</p>
    </div>
  </section>


  <!-- Konten Menu -->
  <section class="fitur-section">
    <h3 class="slogan">"Cepat, Mudah, Transparan dan Pasti"</h3>
    <div class="fitur-container">
      <div class="fitur-row">
        <a href="https://dpmptsp.cimahikota.go.id/member/login" class="fitur-box">
          <img src="{{ asset('img/icons/pelayanan_online.png') }}" class="fitur-img" alt="Pelayanan Online">
          <p>Layanan Online</p>
        </a>
        <a href="https://oss.go.id/en" class="fitur-box">
          <img src="{{ asset('img/icons/oss.png') }}" class="fitur-img" alt="OSS">
          <p>Online Single Submission</p>
        </a>
        <a href="#" class="fitur-box">
          <img src="{{ asset('img/icons/lkpm.png') }}" class="fitur-img" alt="LKPM">
          <p>LKPM</p>
        </a>
        <a href="https://dpmptsp.cimahikota.go.id/member/login" class="fitur-box">
          <img src="{{ asset('img/icons/monitoring.png') }}" class="fitur-img" alt="Monitoring">
          <p>Monitoring Berkas</p>
        </a>
      </div>
      <div class="fitur-row">
        <a href="{{ route('jenislayanan') }}" class="fitur-box">
          <img src="{{ asset('img/icons/persyaratan.png') }}" class="fitur-img" alt="Persyaratan">
          <p>Persyaratan</p>
        </a>
        <a href="https://docs.google.com/forms/d/1VT9iDv0e1urs21YT8Jc7FaOd2XhXStssh-K8VG7T9Rc/viewform?pli=1&pli=1&edit_requested=true" class="fitur-box">
          <img src="{{ asset('img/icons/survey.png') }}" class="fitur-img" alt="Survey">
          <p>Survey Kepuasan Masyarakat</p>
        </a>
        <a href="{{ route('regulasi') }}" class="fitur-box">
          <img src="{{ asset('img/icons/regulasi.png') }}" class="fitur-img" alt="Regulasi">
          <p>Regulasi</p>
        </a>
        <a href="#" class="fitur-box">
          <img src="{{ asset('img/icons/peta.png') }}" class="fitur-img" alt="Peta Investasi">
          <p>Peta Investasi</p>
        </a>
      </div>
    </div>
    <h3 class="slogan">"Mewujudkan Cimahi Baru, Maju, Agamis, dan Berbudaya"</h3>
  </section>

<!-- Maklumat Pelayanan -->
<div class="maklumat-section">
  <div class="maklumat-title-judul">
    MAKLUMAT PELAYANAN
    <div class="maklumat-underline"></div>
  </div>
  <div class="maklumat-image">
    <img src="{{ asset('img/maklumat.jpg') }}" alt="Maklumat">
  </div>
  <div class="maklumat-container">
    <p>Dengan ini kami menyatakan sanggup menyelenggarakan pelayanan</p>
    <p>Kami bersedia memberikan pelayanan sesuai kewajiban dan akan melaksanakan perbaikan secara terus menerus</p>
    <p>Kami bersedia untuk menerima sanksi dan atau memberikan kompensasi apabila pelayanan yang diberikan tidak sesuai dengan standar</p>
  </div>
</div>

<!-- Pengumuman dan Agenda (info) -->
<section class="info-section">
  <div class="info-container">
    
    <!-- ANNOUNCEMENT -->
    <div class="info-wrapper">
      <div class="info-header">
        <i class="fas fa-bullhorn"></i>
        <h3>PENGUMUMAN</h3>
      </div>
      <div class="info-box">
        <div class="info-list">
          @forelse($pengumuman as $item)
            <div class="info-item">
              <span class="info-date">
                <i class="bi bi-calendar-event me-1"></i>{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}</span>
              <span class="info-text"
                    onclick="showModal('{{ addslashes($item->judul) }}', '{{ addslashes($item->isi) }}')">
                <strong>{{ $item->judul }}</strong>
              </span>
            </div>
          @empty
            <div class="info-item text-muted">Belum ada pengumuman.</div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- AGENDA -->
    <div class="info-wrapper">
      <div class="info-header">
        <i class="fas fa-clipboard-list"></i>
        <h3>AGENDA</h3>
      </div>
      <div class="info-box">
        <div class="info-list">
          @forelse($agenda as $item)
            <div class="info-item">
              <span class="info-date">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}</span>
              <span class="info-text"
                    onclick="showModal('{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi) }}')">
                <strong>{{ $item->judul }}</strong>
              </span>
            </div>
          @empty
            <div class="info-item text-muted">Belum ada agenda.</div>
          @endforelse
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Modal Pengumuman dan Agenda-->
<div class="modal fade" id="infoModal" tabindex="-1" aria-labelledby="infoModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="infoModalLabel"></h5>
        <span class="close">&times;</span>
      </div>
      <div class="modal-body" id="infoModalBody"></div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>


<!-- Berita -->
<section class="berita-terkini">
  <h2 class="judul-berita">BERITA TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev berita-prev">&#10094;</div>
    <div class="slider-btn next berita-next">&#10095;</div>

    <div class="swiper berita-swiper">
      <div class="swiper-wrapper">
        @forelse ($berita as $item)
        <div class="swiper-slide">
          <div class="card-berita">
            @if($item->gambar)
              <img src="{{ asset('storage/' . $item->gambar) }}" alt="Berita">
            @else
              <img src="{{ asset('img/no-image.png') }}" alt="Berita">
            @endif

            <p class="tanggal">
              <i class="fa fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
            <h4>{{ $item->judul }}</h4>
            <p class="excerpt">
              {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
            </p>
            <a href="#"
              class="btn-selengkapnya"
              data-judul="{{ $item->judul }}"
              data-isi="{{ strip_tags($item->isi) }}"
              data-gambar="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('img/no-image.png') }}">
              Selengkapnya
            </a>
          </div>
        </div>
        @empty
          <div class="no-berita">Belum ada berita.</div>
        @endforelse
      </div>
    </div>
  </div>
  <!-- Modal -->
  <div id="beritaModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <img id="modalGambar" src="" alt="Gambar Berita">
      <h3 id="modalJudul"></h3>
      <p id="modalIsi"></p>
    </div>
  </div>
</section>


<!-- Artikel -->
<section class="artikel-terkini">
  <h2 class="judul-artikel">ARTIKEL TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev artikel-prev">&#10094;</div>
    <div class="slider-btn next artikel-next">&#10095;</div>

    <div class="swiper artikel-swiper">
      <div class="swiper-wrapper">
        @forelse ($artikel as $item)
        <div class="swiper-slide">
          <div class="card-artikel">
            @if($item->gambar)
              <img src="{{ asset('storage/' . $item->gambar) }}" alt="artikel">
            @else
              <img src="{{ asset('img/no-image.png') }}" alt="artikel">
            @endif

            <p class="tanggal">
              <i class="fa fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
            <h4>{{ $item->judul }}</h4>
            <p class="excerpt">
              {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
            </p>
            <a href="#"
              class="btn-selengkapnya"
              data-judul="{{ $item->judul }}"
              data-isi="{{ strip_tags($item->isi) }}"
              data-gambar="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('img/no-image.png') }}">
              Selengkapnya
            </a>
          </div>
        </div>
        @empty
          <div class="no-artikel">Belum ada artikel.</div>
        @endforelse
      </div>
    </div>
  </div>
  <!-- Modal -->
  <div id="artikelModal" class="modal">
    <div class="modal-content">
      <span class="close">&times;</span>
      <img id="modalGambar" src="" alt="Gambar artikel">
      <h3 id="modalJudul"></h3>
      <p id="modalIsi"></p>
    </div>
  </div>
</section>


<!-- Photo Activities Section -->
<div id="galeri-data" data-galeri='@json($galeriJs)'></div>

<div class="photo-section">
    <h2 class="section-title">FOTO KEGIATAN</h2>

    @if($galeri->count() > 0)
        <div class="slider-wrapper">
            <div class="slider-btn prev photo-prev">&#10094;</div>
            <div class="slider-btn next photo-next">&#10095;</div>

            <div class="photo-grid">
                @foreach($galeri->take(4) as $index => $item)
                    <div class="photo-item photo{{ $index + 1 }}">
                        <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->judul }}">
                        <div class="photo-overlay">
                            <div class="photo-title">{{ $item->judul }}</div>
                            <div class="photo-date">
                                Raw: {{ $item->tanggal ?? 'NULL' }}
                                <br>
                                Tampil: 
                                {{ $item->tanggal 
                                    ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') 
                                    : ($item->created_at 
                                        ? $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y H:i') 
                                        : '-') }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="slide-indicators"></div>
    @else
        <div class="text-center py-5">
            <p class="text-muted">Belum ada foto kegiatan yang tersedia.</p>
        </div>
    @endif
</div>


<!-- Video Section -->
<div class="video-section">
  <h2 class="section-title">VIDEO KEGIATAN</h2>

  <div class="video-grid">
    <!-- Video Utama -->
    <div class="video-main">
      @if($videos->count() > 0)
        @php
          $first = $videos->first();
          $firstId = getYoutubeId($first->link_youtube);
        @endphp

        @if($firstId)
          <iframe id="main-video"
                  src="https://www.youtube.com/embed/{{ $firstId }}"
                  frameborder="0"
                  allow="autoplay; encrypted-media"
                  allowfullscreen>
          </iframe>

          <div class="video-overlay">
            <div class="video-title">{{ $first->judul }}</div>
            <div class="video-date">{{ $first->created_at->format('Y-m-d') }}</div>
          </div>
        @endif
      @endif
    </div>

    <!-- Video Sidebar -->
    <div class="video-sidebar">
      @foreach($videos->skip(1) as $video)
        @php $id = getYoutubeId($video->link_youtube); @endphp
        @if($id)
          <div class="video-item" data-video="https://www.youtube.com/embed/{{ $id }}">
            <img src="https://img.youtube.com/vi/{{ $id }}/hqdefault.jpg" alt="{{ $video->judul }}">
            <div class="video-overlay">
              <div class="video-title">{{ $video->judul }}</div>
              <div class="video-date">{{ $video->created_at->format('Y-m-d') }}</div>
            </div>
          </div>
        @endif
      @endforeach
    </div>
  </div>
</div>

<!-- Statistics Section -->
<div class="stats-section">
  <div class="stat-pengunjung">
    <h4>STATISTIK PENGUNJUNG</h4>
  </div>
  <div class="stats-grid">
    <div class="stat-item">
      <div class="stat-circle">
        <div class="stat-number">539</div>
      </div>
      <div class="stat-label">Hari ini</div>
    </div>
    <div class="stat-item">
      <div class="stat-circle">
        <div class="stat-number">8293</div>
      </div>
      <div class="stat-label">Bulan ini</div>
    </div>
    <div class="stat-item">
      <div class="stat-circle">
        <div class="stat-number">82939</div>
      </div>
      <div class="stat-label">Tahun ini</div>
    </div>
  </div>
</div>

<!-- Tautan Terkait -->
<div class="tautan">
  <div class="tautan-terkait">
    <h4>TAUTAN TERKAIT</h4>
  </div>
  <div class="tautan-logo">
    <a href="https://www.bkpm.go.id/" target="_blank">
      <img src="{{ asset('img/logo_bkpm.png') }}" alt="Logo BKPM">
    </a>
    <a href="https://dpmptsp.cimahikota.go.id/" target="_blank">
      <img src="{{ asset('img/logo_dinaspmptsp.png') }}" alt="Logo Dinas PMPTSP">
    </a>
    <a href="https://www.cimahikota.go.id/" target="_blank">
      <img src="{{ asset('img/logo_cimahi.png') }}" alt="Logo Cimahi">
    </a>
  </div>
</div>


<!--footer-->
@include('layouts.footer')


<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JavaScript -->
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const popup = document.getElementById('infoModal');
    const closeBtn = document.querySelector('.popup-close');

    // Selalu tampilkan popup setiap load
    popup.style.display = 'flex';

    closeBtn.addEventListener('click', function () {
      popup.style.display = 'none';
    });

    popup.addEventListener('click', function (e) {
      if (e.target === popup) {
        popup.style.display = 'none';
      }
    });
  });
    // Video Kegiatan
    document.addEventListener('DOMContentLoaded', function () {
        const mainVideo = document.getElementById('main-video');
        const videoItems = document.querySelectorAll('.video-item');

        videoItems.forEach(item => {
            item.addEventListener('click', () => {
                const url = item.getAttribute('data-video');
                if (url && mainVideo) {
                    mainVideo.src = url;

                    // Highlight aktif
                    document.querySelectorAll('.video-item.active')
                        .forEach(a => a.classList.remove('active'));
                    item.classList.add('active');
                }
            });
        });
    });

    // Foto
    const galeriDataEl = document.getElementById('galeri-data');
    const galeriData = JSON.parse(galeriDataEl.dataset.galeri);
    console.log(galeriData);

    // Convert galeri data ke sets of 4
    const photoSets = [];
    const itemsPerSet = 4;

    for (let i = 0; i < galeriData.length; i += itemsPerSet) {
        const set = {};
        const chunk = galeriData.slice(i, i + itemsPerSet);

        chunk.forEach((item, index) => {
            set[`photo${index + 1}`] = {
                img: `storage/${item.foto}`,
                title: item.judul,
                date: item.tanggal
            };
        });

        photoSets.push(set);
    }

    let currentIndex = 0;
    const photoGrid = document.querySelector('.photo-grid');
    const indicators = document.querySelector('.slide-indicators');
    const prevBtn = document.querySelector('.photo-prev');
    const nextBtn = document.querySelector('.photo-next');

    function updatePhotoGrid() {
        if (photoSets.length === 0) return;

        const currentSet = photoSets[currentIndex];
        const items = photoGrid.querySelectorAll('.photo-item');

        items.forEach(item => item.style.display = 'none');

        Object.keys(currentSet).forEach((photoKey, index) => {
            if (items[index]) {
                const photoData = currentSet[photoKey];
                const item = items[index];

                item.style.display = 'block';
                const img = item.querySelector('img');
                const title = item.querySelector('.photo-title');
                const date = item.querySelector('.photo-date');

                if (img && photoData) {
                    img.src = `{{ asset('') }}${photoData.img}`;
                    img.alt = photoData.title;
                }
                if (title && photoData) title.textContent = photoData.title;
                if (date && photoData) date.textContent = photoData.date;
            }
        });

        if (indicators) {
            indicators.querySelectorAll('.indicator').forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }
    }

    // Buat indikator
    if (photoSets.length > 1) {
        photoSets.forEach((_, i) => {
            const dot = document.createElement('div');
            dot.classList.add('indicator');
            if (i === 0) dot.classList.add('active');
            dot.addEventListener('click', () => {
                currentIndex = i;
                updatePhotoGrid();
            });
            if (indicators) indicators.appendChild(dot);
        });
    }

    // Tombol prev/next
    if (prevBtn && nextBtn && photoSets.length > 1) {
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex - 1 + photoSets.length) % photoSets.length;
            updatePhotoGrid();
        });

        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex + 1) % photoSets.length;
            updatePhotoGrid();
        });
    } else {
        if (prevBtn) prevBtn.style.display = 'none';
        if (nextBtn) nextBtn.style.display = 'none';
    }

    updatePhotoGrid();

    // Swipe support mobile
    let touchStartX = 0;
    let touchStartY = 0;
    let isSwiping = false;

    function initSwipeDetection() {
        if (!photoGrid) return;

        photoGrid.addEventListener('touchstart', (e) => {
            if (window.innerWidth > 768) return;
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
            isSwiping = false;
        }, { passive: true });

        photoGrid.addEventListener('touchmove', (e) => {
            if (window.innerWidth > 768) return;
            const touchX = e.touches[0].clientX;
            const touchY = e.touches[0].clientY;
            const deltaX = touchX - touchStartX;
            const deltaY = touchY - touchStartY;

            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 10) {
                isSwiping = true;
                e.preventDefault();
            }
        }, { passive: false });

        photoGrid.addEventListener('touchend', (e) => {
            if (window.innerWidth > 768 || !isSwiping) return;
            const touchEndX = e.changedTouches[0].clientX;
            const deltaX = touchEndX - touchStartX;

            if (Math.abs(deltaX) > 50) {
                if (deltaX > 0) {
                    currentIndex = (currentIndex - 1 + photoSets.length) % photoSets.length;
                } else {
                    currentIndex = (currentIndex + 1) % photoSets.length;
                }
                updatePhotoGrid();
            }

            isSwiping = false;
            touchStartX = 0;
            touchStartY = 0;
        }, { passive: true });
    }

    document.addEventListener('DOMContentLoaded', initSwipeDetection);

    // Hero Image
    const images = [
        "{{ asset('img/1.png') }}",
        "{{ asset('img/2.png') }}",
        "{{ asset('img/3.png') }}"
    ];
    const imageElement = document.getElementById('hero-image');
    const fallback = document.querySelector('.hero-fallback');
    let index = 0;
    const intervalTime = 6000;

    function showNextImage() {
        if (!images.length) return;
        let currentIndex = index % images.length;
        const testImg = new Image();

        testImg.onload = function () {
            // Fade out dulu
            imageElement.style.opacity = 0;
            setTimeout(() => {
                imageElement.src = images[currentIndex];
                imageElement.style.opacity = 1;
                fallback.style.display = 'none';
                index++;
            }, 1000);
        };

        testImg.onerror = function () {
            console.warn('Image not found:', images[currentIndex]);
            index++;
            if (index >= images.length) {
                imageElement.style.display = 'none';
                fallback.style.display = 'block';
                clearInterval(sliderInterval);
            } else {
                showNextImage();
            }
        };

        testImg.src = images[currentIndex];
    }

    // Pengumuman dan Agenda
    function showModal(judul, isi) {
        document.getElementById('infoModalLabel').innerText = judul;
        document.getElementById('infoModalBody').innerHTML = isi.replace(/\n/g, '<br>');
        var infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
        infoModal.show();
    }

    // Berita dan Artikel
    const sliderInterval = setInterval(showNextImage, intervalTime);
    showNextImage();

    document.addEventListener("DOMContentLoaded", function () {
        // Swiper init Berita dan Artikel
        new Swiper(".berita-swiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            navigation: {
                nextEl: ".berita-next",
                prevEl: ".berita-prev",
            },
            breakpoints: {
                1024: { slidesPerView: 4 },
                768: { slidesPerView: 2 },
                480: { slidesPerView: 1 },
            }
        });

        new Swiper(".artikel-swiper", {
            slidesPerView: 4,
            spaceBetween: 20,
            navigation: {
                nextEl: ".artikel-next",
                prevEl: ".artikel-prev",
            },
            breakpoints: {
                1024: { slidesPerView: 4 },
                768: { slidesPerView: 2 },
                480: { slidesPerView: 1 },
            }
        });

        // Modal Berita
        document.querySelectorAll('.berita-terkini .btn-selengkapnya').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const judul = this.getAttribute('data-judul');
                const isi = this.getAttribute('data-isi');
                const gambar = this.getAttribute('data-gambar');

                document.getElementById('modalJudul').textContent = judul;
                document.getElementById('modalIsi').innerHTML = isi;
                document.getElementById('modalGambar').src = gambar;
                document.getElementById('beritaModal').style.display = 'block';
            });
        });

        // Modal Artikel
        document.querySelectorAll('.artikel-terkini .btn-selengkapnya').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                const judul = this.getAttribute('data-judul');
                const isi = this.getAttribute('data-isi');
                const gambar = this.getAttribute('data-gambar');

                document.querySelector('#artikelModal #modalJudul').textContent = judul;
                document.querySelector('#artikelModal #modalIsi').innerHTML = isi;
                document.querySelector('#artikelModal #modalGambar').src = gambar;
                document.getElementById('artikelModal').style.display = 'block';
            });
        });

        // Tutup modal
        document.querySelectorAll('.modal .close').forEach(btn => {
            btn.addEventListener('click', function () {
                this.closest('.modal').style.display = 'none';
            });
        });

        window.addEventListener('click', function (e) {
            document.querySelectorAll('.modal').forEach(modal => {
                if (e.target == modal) modal.style.display = 'none';
            });
        });

        // Animated statistics
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            const finalValue = parseInt(stat.textContent.replace(/\D/g, ''), 10);
            if (isNaN(finalValue)) return;

            const duration = 2000;
            const increment = finalValue / (duration / 50);
            let currentValue = 0;

            const timer = setInterval(() => {
                currentValue += increment;
                if (currentValue >= finalValue) {
                    currentValue = finalValue;
                    clearInterval(timer);
                }
                stat.textContent = Math.floor(currentValue).toLocaleString();
            }, 50);
        });
    });
</script>
<script type="text/javascript">
    (function () {
      let s1 = document.createElement('script'),
        s0 = document.getElementsByTagName('script')[0];
      s1.async = true;
      s1.src = 'https://livechat.ocaindonesia.co.id/widget-min.js';
      s1.setAttribute('license',
      '67625b51abfc560021e956e1');
      s0.parentNode.insertBefore(s1, s0);
    })();
  </script>

</body> 
</html>
