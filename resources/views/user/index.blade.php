@php
    // =========================
    // Hero Section
    // =========================
    use App\Models\Hero;
    $heroFiles = Hero::query()
        ->whereNotNull('file')
        ->pluck('file')
        ->filter()
        ->values()
        ->all();

    $heroImageUrls = [];
    foreach ($heroFiles as $path) {
        $heroImageUrls[] = asset('storage/' . $path);
    }

    if (empty($heroImageUrls)) {
        $heroImageUrls = [
            asset('img/1.png'),
            asset('img/2.png'),
            asset('img/3.png'),
        ];
    }

    // URL pertama untuk img awal
    $firstHeroUrl = $heroImageUrls[0] ?? asset('img/1.png');

    // =========================
    // Tautan Section
    // =========================
    use App\Models\Tautan;
    $tautans = Tautan::all();

    // =========================
    // Galeri Section
    // =========================
    use App\Models\Galeri;
    $galeriJs = Galeri::latest()->get();
    $galeri = Galeri::latest()->get();

    // =========================
    // Video Section
    // =========================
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

    // =========================
    // Berita Section
    // =========================
    use App\Models\Berita;
    $berita = Berita::latest()->take(8)->get();

    // =========================
    // Artikel Section
    // =========================
    use App\Models\Artikel;
    $artikel = Artikel::latest()->take(8)->get();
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

  <!-- AOS CSS -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <!-- CSRF Token -->
  <meta name="csrf-token" content="{{ csrf_token() }}">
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

  <!-- Tombol Scroll to Top -->
  <button id="scrollToTopBtn" title="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Hero Section -->
  <section class="hero">
      <div id="hero-data" data-images='@json($heroImageUrls)' style="display: none;"></div>
      <img id="hero-image" src="{{ $firstHeroUrl }}" alt="Hero Image" style="transition: opacity 1s ease;">
      <div class="hero-fallback">
          <h1>Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</h1>
          <p>Kota Cimahi</p>
      </div>
  </section>

  <!-- Konten Menu -->
  <section class="fitur-section">
    <h3 class="slogan animate-on-scroll">"Cepat, Mudah, Transparan dan Pasti"</h3>
    <div class="fitur-container">
      <div class="fitur-row">
        <a href="https://dpmptsp.cimahikota.go.id/member/login" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/pelayanan_online.png') }}" class="fitur-img" alt="Pelayanan Online">
          <p>Layanan Online</p>
        </a>
        <a href="https://oss.go.id/en" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/oss.png') }}" class="fitur-img" alt="OSS">
          <p>Online Single Submission</p>
        </a>
        <a href="#" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/lkpm.png') }}" class="fitur-img" alt="LKPM">
          <p>LKPM</p>
        </a>
        <a href="https://dpmptsp.cimahikota.go.id/member/login" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/monitoring.png') }}" class="fitur-img" alt="Monitoring">
          <p>Monitoring Berkas</p>
        </a>
      </div>
      <div class="fitur-row">
        <a href="{{ route('jenislayanan') }}" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/persyaratan.png') }}" class="fitur-img" alt="Persyaratan">
          <p>Persyaratan</p>
        </a>
        <a href="https://docs.google.com/forms/d/1VT9iDv0e1urs21YT8Jc7FaOd2XhXStssh-K8VG7T9Rc/viewform?pli=1&pli=1&edit_requested=true" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/survey.png') }}" class="fitur-img" alt="Survey">
          <p>Survey Kepuasan Masyarakat</p>
        </a>
        <a href="{{ route('regulasi') }}" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/regulasi.png') }}" class="fitur-img" alt="Regulasi">
          <p>Regulasi</p>
        </a>
        <a href="#" class="fitur-box animate-on-scroll">
          <img src="{{ asset('img/icons/peta.png') }}" class="fitur-img" alt="Peta Investasi">
          <p>Peta Investasi</p>
        </a>
      </div>
    </div>
    <h3 class="slogan animate-on-scroll">"Mewujudkan Cimahi Baru, Maju, Agamis, dan Berbudaya"</h3>
  </section>

  <!-- Maklumat Pelayanan -->
  <div class="maklumat-section">
    <div class="maklumat-title-judul" data-aos="fade-up">
      MAKLUMAT PELAYANAN
      <div class="maklumat-underline"></div>
    </div>
    <div class="maklumat-image" data-aos="fade-right">
      <img src="{{ asset('img/maklumat.jpg') }}" alt="Maklumat">
    </div>
    <div class="maklumat-container" data-aos="fade-left">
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
        <div class="info-header" data-aos="fade-down">
          <i class="fas fa-bullhorn"></i>
          <h3>PENGUMUMAN</h3>
        </div>
        <div class="info-box" data-aos="fade-up" data-aos-delay="100">
          <div class="info-list">
            @forelse($pengumuman as $item)
              <div class="info-item" data-aos="fade-up" data-aos-delay="200">
                <span class="info-date">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}</span>
                <span class="info-text"
                      onclick="showModal('{{ addslashes($item->judul) }}', '{{ addslashes($item->isi) }}')">
                  <strong>{{ $item->judul }}</strong>
                </span>
              </div>
            @empty
              <div class="info-item text-muted" data-aos="fade-up">Belum ada pengumuman.</div>
            @endforelse
          </div>
        </div>
      </div>

      <!-- AGENDA -->
      <div class="info-wrapper">
        <div class="info-header" data-aos="fade-down">
          <i class="fas fa-clipboard-list"></i>
          <h3>AGENDA</h3>
        </div>
        <div class="info-box" data-aos="fade-up" data-aos-delay="100">
          <div class="info-list">
            @forelse($agenda as $item)
              <div class="info-item" data-aos="fade-up" data-aos-delay="200">
                <span class="info-date">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}</span>
                <span class="info-text"
                      onclick="showModal('{{ addslashes($item->judul) }}', '{{ addslashes($item->deskripsi) }}')">
                  <strong>{{ $item->judul }}</strong>
                </span>
              </div>
            @empty
              <div class="info-item text-muted" data-aos="fade-up">Belum ada agenda.</div>
            @endforelse
          </div>
        </div>
      </div>
    </div>
  </section>


<!-- Berita -->
<section class="berita-terkini">
  <h2 class="judul-berita" data-aos="fade-up">BERITA TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev berita-prev">&#10094;</div>
    <div class="slider-btn next berita-next">&#10095;</div>

    <div class="swiper berita-swiper">
      <div class="swiper-wrapper">
        @forelse ($berita as $index => $item)
          <div class="swiper-slide" 
               data-aos="fade-up" 
               data-aos-delay="{{ 100 * ($index + 1) }}">
            <div class="card-berita">
              @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Berita">
              @else
                <img src="{{ asset('img/no-image.png') }}" alt="Berita">
              @endif

              <p class="tanggal">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
              <h4>{{ $item->judul }}</h4>
              <p class="excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
              </p>
              <a href="{{ route('berita.show', $item->id) }}" class="btn-selengkapnya">Selengkapnya</a>
            </div>
          </div>
        @empty
          <div class="no-berita" data-aos="zoom-out-left">Belum ada berita.</div>
        @endforelse
      </div>
    </div>
  </div>
</section>


<!-- Artikel -->
<section class="artikel-terkini">
  <h2 class="judul-artikel" data-aos="fade-up">ARTIKEL TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev artikel-prev">&#10094;</div>
    <div class="slider-btn next artikel-next">&#10095;</div>

    <div class="swiper artikel-swiper">
      <div class="swiper-wrapper">
        @forelse ($artikel as $index => $item)
          <div class="swiper-slide" 
               data-aos="fade-up" 
               data-aos-delay="{{ 100 * ($index + 1) }}">
            <div class="card-artikel">
              @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="Artikel">
              @else
                <img src="{{ asset('img/no-image.png') }}" alt="Artikel">
              @endif

              <p class="tanggal">{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}</p>
              <h4>{{ $item->judul }}</h4>
              <p class="excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
              </p>
              <a href="{{ route('artikel.show', $item->id) }}" class="btn-selengkapnya">Selengkapnya</a>
            </div>
          </div>
        @empty
          <div class="no-artikel" data-aos="zoom-out-left">Belum ada artikel.</div>
        @endforelse
      </div>
    </div>
  </div>
</section>


<!-- Photo Activities Section -->
<div id="galeri-data" data-galeri='@json($galeriJs)'></div>
<div class="photo-section">
    <!-- Judul muncul dulu -->
    <h2 class="section-title"
        data-aos="fade-up"
        data-aos-offset="50" 
        data-aos-delay="0"> 
        FOTO KEGIATAN
    </h2>

    @if($galeri->count() > 0)
    <div class="slider-wrapper">
        <div class="slider-btn prev photo-prev">&#10094;</div>
        <div class="slider-btn next photo-next">&#10095;</div>

        <div class="photo-grid">
            @foreach($galeri->take(4) as $index => $item)
            <div class="photo-item photo{{ $index + 1 }}"
                 data-aos="zoom-in-up"
                 data-aos-offset="50"                    
                 data-aos-delay="{{ 20 * $index }}">     
                <img src="{{ asset('uploads/'.$item->foto) }}" alt="{{ $item->judul }}">
                <div class="photo-overlay">
                    <div class="photo-title">{{ $item->judul }}</div>
                    <div class="photo-date">{{ \Carbon\Carbon::parse($item->tanggal)->format('Y-m-d') }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="galeri-footer">
    <div class="slide-indicators">
        <!-- indikator titik -->
    </div>
    <div class="selengkapnya-wrapper">
        <a href="{{ route('galeri.index') }}" class="selengkapnya-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>

    @else
    <div class="text-center py-5">
        <p class="text-muted">Belum ada foto kegiatan yang tersedia.</p>
    </div>
    @endif
    

</div>
<!-- Modal Popup -->
<div id="photoModal" class="photo-modal">
  <div class="modal-content">
    <span class="close-btn">&times;</span>
    <img id="modalImage" src="" alt="">
    <div class="modal-info">
      <h3 id="modalTitle"></h3>
      <p id="modalDate"></p>
    </div>
  </div>
</div>


<!-- Video Section -->
<div class="video-section">
    <!-- Judul muncul dulu -->
    <h2 class="section-title"
        data-aos="fade-up"
        data-aos-offset="50"
        data-aos-delay="0">
        VIDEO KEGIATAN
    </h2>

    <div class="video-grid">
        <!-- Video Utama -->
        <div class="video-main"
             data-aos="zoom-in-up"
             data-aos-offset="50"
             data-aos-delay="20">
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
        <div class="video-sidebar" data-aos="fade-up-left" data-aos-delay="20" data-aos-offset="50">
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
    <div class="info-footer mt-2" style="padding:20px; text-align:right;">
        <a href="{{ route('video.index') }}" class="selengkapnya-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
        </a>
    </div>
</div>



<!-- Statistics Section -->
<div class="stats-section" data-aos="fade-up" data-aos-delay="50" data-aos-offset="100">
  <div class="stat-pengunjung" data-aos="fade-up" data-aos-delay="0">
    <h4>STATISTIK PENGUNJUNG</h4>
  </div>
  <div class="stats-grid">
    <div class="stat-item" data-aos="zoom-in" data-aos-delay="50">
      <div class="stat-circle">
        <div class="stat-number" id="today-count"></div>
      </div>
      <div class="stat-label">Hari ini</div>
    </div>
    <div class="stat-item" data-aos="zoom-in" data-aos-delay="100">
      <div class="stat-circle">
        <div class="stat-number" id="month-count"></div>
      </div>
      <div class="stat-label">Bulan ini</div>
    </div>
    <div class="stat-item" data-aos="zoom-in" data-aos-delay="150">
      <div class="stat-circle">
        <div class="stat-number" id="year-count"></div>
      </div>
      <div class="stat-label">Tahun ini</div>
    </div>
  </div>
</div>

<!-- Tautan Terkait -->
<div class="tautan" data-aos="fade-up" data-aos-delay="50" data-aos-offset="100">
  <div class="tautan-terkait">
    <h4>TAUTAN TERKAIT</h4>
  </div>

  <div class="tautan-logo" data-aos="fade-up" data-aos-delay="100">
    <div class="tautan-scroll">
      @foreach($tautans as $item)
        <a href="{{ $item->link }}" target="_blank" class="tautan-item" title="{{ $item->judul }}" 
           data-aos="zoom-in" data-aos-delay="{{ 50 * ($loop->index + 1) }}">
          <img src="{{ asset('storage/'.$item->file) }}" alt="{{ $item->judul }}">
          <span class="tautan-tooltip">{{ $item->judul }}</span>
        </a>
      @endforeach
    </div>
  </div>
</div>


<!--footer-->
@include('layouts.footer')


<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script src="{{ asset('js/visitor-stats.js') }}"></script>

<!-- JavaScript -->
<script>
// =========================
// INITIALIZATION & AOS SETUP
// =========================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 1000,
        once: true
    });

    // Initialize all components
    initScrollAnimations();
    initPopup();
    initScrollToTop();
    initHeroSlider();
    initModals();
    initSwipers();
    initVideoSection();
    initPhotoSection();
    initVisitorStats();
});

// =========================
// SCROLL ANIMATIONS
// =========================
function initScrollAnimations() {
    const elements = document.querySelectorAll(".animate-on-scroll");

    function checkScroll() {
        const triggerBottom = window.innerHeight * 0.9;

        elements.forEach((el, index) => {
            const rect = el.getBoundingClientRect();
            if (rect.top < triggerBottom) {
                setTimeout(() => {
                    el.classList.add("show");
                }, index * 150);
            }
        });
    }

    window.addEventListener("scroll", checkScroll);
    checkScroll();
}

// =========================
// POPUP SECTION
// =========================
function initPopup() {
    const popup = document.getElementById('infoModal');
    const closeBtn = document.querySelector('.popup-close');

    if (popup && closeBtn) {
        // Show popup on load
        popup.style.display = 'flex';

        // Close button handler
        closeBtn.addEventListener('click', function() {
            popup.style.display = 'none';
        });

        // Click outside to close
        popup.addEventListener('click', function(e) {
            if (e.target === popup) {
                popup.style.display = 'none';
            }
        });
    }
}

// =========================
// SCROLL TO TOP BUTTON
// =========================
function initScrollToTop() {
    const scrollBtn = document.getElementById('scrollToTopBtn');

    if (scrollBtn) {
        // Show/hide button based on scroll position
        window.addEventListener('scroll', () => {
            if (window.scrollY > 300) {
                scrollBtn.style.display = 'flex';
            } else {
                scrollBtn.style.display = 'none';
            }
        });

        // Scroll to top on click
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
}

// =========================
// HERO IMAGE SLIDER 
// =========================
function initHeroSlider() {
    const heroDataEl = document.getElementById('hero-data');
    if (!heroDataEl) return;

    const heroImages = JSON.parse(heroDataEl.dataset.images);
    const imgEl = document.getElementById('hero-image');
    const fallbackEl = document.querySelector('.hero-fallback');

    if (!heroImages || heroImages.length < 2) {
        if (fallbackEl) fallbackEl.style.display = 'none';
        return;
    }

    let heroIdx = 1;
    let failedImages = new Set(); 
    const HERO_INTERVAL_MS = 6000;
    let heroInterval;
    let isSliding = false; 

    function showNextHero() {
        if (isSliding) return; 
        
        if (failedImages.size >= heroImages.length) {
            console.warn('All hero images failed to load, showing fallback');
            imgEl.style.display = 'none';
            if (fallbackEl) fallbackEl.style.display = 'block';
            if (heroInterval) clearInterval(heroInterval);
            return;
        }

        isSliding = true;
        let attempts = 0;
        const maxAttempts = heroImages.length;

        function tryNextImage() {
            if (attempts >= maxAttempts) {
                console.warn('Exceeded max attempts, stopping slider');
                isSliding = false;
                return;
            }

            const nextIdx = heroIdx % heroImages.length;
            const imageUrl = heroImages[nextIdx];
            
            if (failedImages.has(imageUrl)) {
                heroIdx++;
                attempts++;
                tryNextImage();
                return;
            }

            const probe = new Image();

            probe.onload = function() {
                imgEl.style.opacity = 0;
                setTimeout(() => {
                    imgEl.src = imageUrl;
                    imgEl.style.opacity = 1;
                    if (fallbackEl) fallbackEl.style.display = 'none';
                    heroIdx++;
                    isSliding = false;
                }, 500);
            };

            probe.onerror = function() {
                console.warn('Hero image failed to load:', imageUrl);
                failedImages.add(imageUrl);
                heroIdx++;
                attempts++;
              
                setTimeout(tryNextImage, 100);
            };

            probe.src = imageUrl;
        }

        tryNextImage();
    }

    heroInterval = setInterval(showNextHero, HERO_INTERVAL_MS);
}

// =========================
// MODAL FUNCTIONS (PENGUMUMAN & AGENDA)
// =========================
function initModals() {
    window.showModal = function(judul, isi) {
        const modal = document.getElementById('infoModal');
        const modalLabel = document.getElementById('infoModalLabel');
        const modalBody = document.getElementById('infoModalBody');

        if (modalLabel && modalBody) {
            modalLabel.innerText = judul;
            modalBody.innerHTML = isi.replace(/\n/g, '<br>');
            
            modal.style.display = 'block';
            modal.classList.add('show');
            document.body.style.overflow = 'hidden'; 
        }
    };

    const modal = document.getElementById('infoModal');
    const closeButtons = document.querySelectorAll('[data-bs-dismiss="modal"], .close');
    
    closeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.style.overflow = ''; 
        });
    });

    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    });

    
}

function createModal(modalId, title) {
    if (document.getElementById(modalId)) return;

    const modalHTML = `
        <div id="${modalId}" class="modal" style="display: none;">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">${title}</h5>
                        <span class="close">&times;</span>
                    </div>
                    <div class="modal-body">
                        <img id="modalGambar" src="" alt="" style="width: 100%; margin-bottom: 15px;">
                        <h6 id="modalJudul"></h6>
                        <div id="modalIsi"></div>
                    </div>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    // Add close handler
    const modal = document.getElementById(modalId);
    const closeBtn = modal.querySelector('.close');
    
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    });
}

function showContentModal(modalId, judul, isi, gambar) {
    const modal = document.getElementById(modalId);
    const modalJudul = modal.querySelector('#modalJudul');
    const modalIsi = modal.querySelector('#modalIsi');
    const modalGambar = modal.querySelector('#modalGambar');

    modalJudul.textContent = judul;
    modalIsi.innerHTML = isi;
    modalGambar.src = gambar;

    modal.style.display = 'block';
    document.body.style.overflow = 'hidden';
}

// =========================
// SWIPER INITIALIZATION (BERITA & ARTIKEL)
// =========================
function initSwipers() {
    // Initialize Berita Swiper
    const beritaSwiper = new Swiper(".berita-swiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        loop: false,
        navigation: {
            nextEl: ".berita-next",
            prevEl: ".berita-prev",
        },
        preventClicks: false,              // 🔥 tambahin
        preventClicksPropagation: false,   // 🔥 tambahin
        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            480: {
                slidesPerView: 1,
                spaceBetween: 15
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 20
            }
        }
    });

    // Initialize Artikel Swiper
    const artikelSwiper = new Swiper(".artikel-swiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        loop: false,
        navigation: {
            nextEl: ".artikel-next",
            prevEl: ".artikel-prev",
        },
        preventClicks: false,              // 🔥 tambahin
        preventClicksPropagation: false,   // 🔥 tambahin
        breakpoints: {
            320: {
                slidesPerView: 1,
                spaceBetween: 10
            },
            480: {
                slidesPerView: 1,
                spaceBetween: 15
            },
            768: {
                slidesPerView: 2,
                spaceBetween: 20
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 20
            },
            1200: {
                slidesPerView: 4,
                spaceBetween: 20
            }
        }
    });

    console.log('Swipers initialized:', { beritaSwiper, artikelSwiper });
}

// =========================
// VIDEO SECTION
// =========================
function initVideoSection() {
    const mainVideo = document.getElementById('main-video');
    const videoItems = document.querySelectorAll('.video-item');

    videoItems.forEach(item => {
        item.addEventListener('click', () => {
            const url = item.getAttribute('data-video');
            if (url && mainVideo) {
                mainVideo.src = url;

                // Remove previous active states
                document.querySelectorAll('.video-item.active')
                    .forEach(activeItem => activeItem.classList.remove('active'));
                
                // Add active state to clicked item
                item.classList.add('active');
            }
        });
    });
}

// =========================
// PHOTO GALLERY SECTION 
// =========================
function initPhotoSection() {
    const galeriDataEl = document.getElementById('galeri-data');
    if (!galeriDataEl) return;

    try {
        const galeriData = JSON.parse(galeriDataEl.dataset.galeri);

        if (!galeriData || galeriData.length === 0) return;

        // Convert gallery data to sets of 4
        const photoSets = [];
        const itemsPerSet = 4;

        for (let i = 0; i < galeriData.length; i += itemsPerSet) {
            const set = {};
            const chunk = galeriData.slice(i, i + itemsPerSet);

            chunk.forEach((item, index) => {
                set[`photo${index + 1}`] = {
                    img: item.foto,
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

        if (!photoGrid) return;

        function updatePhotoGrid() {
            if (photoSets.length === 0) return;

            const currentSet = photoSets[currentIndex];
            const items = photoGrid.querySelectorAll('.photo-item');

            // Hide all items first
            items.forEach(item => item.style.display = 'none');

            // Show and update items in current set
            Object.keys(currentSet).forEach((photoKey, index) => {
                if (items[index]) {
                    const photoData = currentSet[photoKey];
                    const item = items[index];

                    item.style.display = 'block';
                    const img = item.querySelector('img');
                    const title = item.querySelector('.photo-title');
                    const date = item.querySelector('.photo-date');

                    if (img && photoData) {
                        const imagePaths = [
                            `/storage/uploads/${photoData.img}`,
                            `/uploads/${photoData.img}`,
                            `/storage/${photoData.img}`,
                            `/img/no-image.png`
                        ];
                        
                        let pathIndex = 0;
                        function tryNextPath() {
                            if (pathIndex >= imagePaths.length) return;
                            const testImg = new Image();
                            testImg.onload = function() {
                                img.src = this.src;
                                img.alt = photoData.title;
                            };
                            testImg.onerror = function() {
                                pathIndex++;
                                tryNextPath();
                            };
                            testImg.src = imagePaths[pathIndex];
                        }
                        tryNextPath();
                    }
                    
                    if (title && photoData) title.textContent = photoData.title;
                    if (date && photoData) {
                        const formattedDate = new Date(photoData.date).toLocaleDateString('id-ID');
                        date.textContent = formattedDate;
                    }
                }
            });

            // Update indicators
            if (indicators) {
                indicators.querySelectorAll('.indicator').forEach((dot, i) => {
                    dot.classList.toggle('active', i === currentIndex);
                });
            }
        }

        // Create indicators
        if (photoSets.length > 1 && indicators) {
            photoSets.forEach((_, i) => {
                const dot = document.createElement('div');
                dot.classList.add('indicator');
                if (i === 0) dot.classList.add('active');
                dot.addEventListener('click', () => {
                    currentIndex = i;
                    updatePhotoGrid();
                });
                indicators.appendChild(dot);
            });
        }

        // Navigation buttons
        if (prevBtn && nextBtn && photoSets.length > 1) {
            prevBtn.style.display = 'block';
            nextBtn.style.display = 'block';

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

        // Initialize first set
        updatePhotoGrid();

        // Swipe support
        initPhotoSwipeSupport(photoGrid, photoSets, () => currentIndex, (newIndex) => {
            currentIndex = newIndex;
            updatePhotoGrid();
        });

        // Init modal (👉 panggil di sini supaya aktif)
        initPhotoModal();

    } catch (error) {
        console.error('Error initializing photo section:', error);
    }
}

function initPhotoSwipeSupport(photoGrid, photoSets, getCurrentIndex, setCurrentIndex) {
    if (!photoGrid || photoSets.length <= 1) return;

    let touchStartX = 0;
    let touchStartY = 0;
    let isSwiping = false;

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
            const currentIndex = getCurrentIndex();
            if (deltaX > 0) {
                setCurrentIndex((currentIndex - 1 + photoSets.length) % photoSets.length);
            } else {
                setCurrentIndex((currentIndex + 1) % photoSets.length);
            }
        }

        isSwiping = false;
    }, { passive: true });
}

// === Modal Logic (FUNGSI TERPISAH) ===
function initPhotoModal() {
    const modal = document.getElementById('photoModal');
    const modalImg = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalDate = document.getElementById('modalDate');
    const closeBtn = modal.querySelector('.close-btn');

    document.querySelectorAll('.photo-item').forEach(item => {
        item.addEventListener('click', () => {
            const img = item.querySelector('img');
            const title = item.querySelector('.photo-title').textContent;
            const date = item.querySelector('.photo-date').textContent;

            modal.style.display = "block";
            modalImg.src = img.src;
            modalTitle.textContent = title;
            modalDate.textContent = date;
        });
    });

    closeBtn.onclick = () => modal.style.display = "none";
    window.onclick = (e) => {
        if (e.target === modal) modal.style.display = "none";
    };
}


// =========================
// VISITOR STATISTICS 
// =========================
class VisitorStats {
    constructor() {
        this.isAnimating = {};
    }

    animateNumber(elementId, targetNumber) {
        const element = document.getElementById(elementId);
        if (!element || this.isAnimating[elementId]) return;

        this.isAnimating[elementId] = true;
        const startNumber = 0;
        const duration = 1500;
        const startTime = performance.now();

        const animate = (time) => {
            const elapsed = time - startTime;
            const progress = Math.min(elapsed / duration, 1);
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            const current = Math.round(startNumber + (targetNumber - startNumber) * easeOutQuart);
            element.textContent = current.toLocaleString('id-ID');

            if (progress < 1) {
                requestAnimationFrame(animate);
            } else {
                this.isAnimating[elementId] = false;
            }
        };

        requestAnimationFrame(animate);
    }

    async recordVisitor() {
        try {
            // hanya kirim sekali per sesi browser
            if (!sessionStorage.getItem('visitor_recorded')) {
                const response = await fetch('/visitor/record', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({ page: window.location.pathname })
                });

                const result = await response.json();
                if (result.success) {
                    sessionStorage.setItem('visitor_recorded', 'true');
                }
            }
        } catch (error) {
            console.error('Visitor recording error:', error.message);
        }
    }

    async fetchStats() {
        try {
            const response = await fetch('/visitor/stats');
            if (response.ok) {
                return await response.json();
            }
        } catch (error) {
            console.error('Stats fetch error:', error.message);
        }
        return { today: 0, month: 0, year: 0 };
    }

    update(stats) {
        this.animateNumber('today-count', stats.today || 0);
        setTimeout(() => this.animateNumber('month-count', stats.month || 0), 300);
        setTimeout(() => this.animateNumber('year-count', stats.year || 0), 600);
    }

    async initialize() {
        await this.recordVisitor();
        const stats = await this.fetchStats();
        this.update(stats);
    }
}

// Jalankan saat halaman siap
document.addEventListener("DOMContentLoaded", () => {
    const stats = new VisitorStats();
    stats.initialize();
});

// =========================
// LIVECHAT WIDGET
// =========================
(function() {
    let s1 = document.createElement('script'),
        s0 = document.getElementsByTagName('script')[0];
    s1.async = true;
    s1.src = 'https://livechat.ocaindonesia.co.id/widget-min.js';
    s1.setAttribute('license', '67625b51abfc560021e956e1');
    s0.parentNode.insertBefore(s1, s0);
})();
</script>

</body> 
</html>
