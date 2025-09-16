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

<!-- Popup Modal -->
<div id="maklumatModal" class="popup">
    <div class="popup-content">
        <div class="popup-header">
            <div class="header-left">
                <i class="fas fa-info-circle"></i>
                <h3>PENGUMUMAN</h3>
            </div>
            <span class="popup-close">&times;</span>
        </div>
        
        <div class="popup-body">
            <!-- Custom Slider Container -->
            <div class="custom-slider-container">
                <div class="custom-slider" id="customSlider">
                    @foreach($popupPengumuman as $key => $item)
                        <div class="slider-item" data-index="{{ $key }}">
                            <div class="pengumuman-card">
                                @if($item->gambar)
                                    <div class="card-image">
                                        <img src="{{ asset('uploads/pengumuman/'.$item->gambar) }}" 
                                             alt="Gambar {{ $item->judul }}" 
                                             class="img-fluid">
                                    </div>
                                @endif
                                
                                <div class="card-content">
                                    <h4>{{ $item->judul }}</h4>
                                    <p class="date-info">
                                        <i class="fa-regular fa-calendar"></i>
                                        {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                    </p>
                                    @if($item->deskripsi)
                                        <p class="description">
                                            {{ Str::limit($item->deskripsi, 200) }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Custom Navigation Controls -->
                @if($popupPengumuman->count() > 1)
                    <button class="slider-button slider-prev" id="prevBtn">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="slider-button slider-next" id="nextBtn">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    
                    <!-- Custom Indicators -->
                    <div class="slider-indicators" id="sliderIndicators">
                        @foreach($popupPengumuman as $key => $item)
                            <button class="indicator @if($key==0) active @endif" data-slide="{{ $key }}"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Tombol Scroll to Top -->
  <button id="scrollToTopBtn" title="Kembali ke atas">
    <i class="fas fa-arrow-up"></i>
  </button>

  <!-- Hero Section -->
  <section class="hero">
      <div id="hero-data" data-images="{{ json_encode($heroImageUrls, JSON_HEX_APOS|JSON_HEX_QUOT) }}" style="display:none;"></div>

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
  <div class="info-container" data-aos="fade-up">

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
                <i class="bi bi-calendar-event me-1"></i>
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}
              </span>
              <span class="info-text info-trigger"
                    data-title="{{ $item->judul }}"
                    data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}"
                    data-body="{!! htmlspecialchars($item->isi) !!}"
                    data-gambar="{{ $item->gambar ? asset('uploads/pengumuman/'.$item->gambar) : '' }}">
                <strong>{{ $item->judul }}</strong>
              </span>
            </div>
          @empty
            <div class="info-item text-muted">Belum ada pengumuman.</div>
          @endforelse
        </div>

        <div class="info-footer mt-2" style="background-color:#DCDCDC; padding:10px; border-radius:5px; text-align:right;">
          <a href="{{ route('pengumuman.index') }}" class="selengkapnya-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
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
          @forelse($agenda ?? [] as $item)
            <div class="info-item">
              <span class="info-date">
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}
              </span>
              <span class="info-text info-trigger"
                    data-title="{{ $item->judul }}"
                    data-tanggal="{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}"
                    data-body="{!! htmlspecialchars($item->isi) !!}">
                <strong>{{ $item->judul }}</strong>
              </span>
            </div>
          @empty
            <div class="info-item text-muted">Belum ada agenda.</div>
          @endforelse
        </div>

        <div class="info-footer mt-2" style="background-color:#DCDCDC; padding:10px; border-radius:5px; text-align:right;">
          <a href="{{ route('agenda.index') }}" class="selengkapnya-link">
            Selengkapnya <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Modal Pengumuman dan Agenda -->
<div id="infoModal" class="modal" style="display: none;">
  <div class="modal-content">
    <span class="close">&times;</span>
    <h3 id="infoModalLabel"></h3>
    <p id="infoModalTanggal" style="font-weight: bold; color: #666; margin-bottom: 15px;"></p>
    <div id="infoModalGambar" class="mb-3 text-center"></div>
    <div id="infoModalBody"></div>
  </div>
</div>


<!-- Berita -->
<section class="berita-terkini" data-aos="fade-up" >
  <h2 class="judul-berita">BERITA TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev berita-prev">&#10094;</div>
    <div class="slider-btn next berita-next">&#10095;</div>

    <div class="swiper berita-swiper">
      <div class="swiper-wrapper">
        @php
          // Filter berita yang dipublish dan batasi maksimal 7
          $beritaPublished = $berita->filter(fn($b) => $b->is_published)->take(7);
        @endphp

        @forelse ($beritaPublished as $item)
          <div class="swiper-slide">
            <div class="card-berita">
              {{-- Thumbnail --}}
              @if($item->gambar)
                <img src="{{ asset('uploads/berita/' . $item->gambar) }}" alt="{{ $item->judul }}">
              @else
                <img src="{{ asset('img/no-image.png') }}" alt="{{ $item->judul }}">
              @endif

              {{-- Tanggal --}}
              <p class="tanggal">
                <i class="fa fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
              </p>

              {{-- Judul --}}
              <h4>{{ $item->judul }}</h4>

              {{-- Excerpt isi --}}
              <p class="excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
              </p>

              <!-- Tombol Selengkapnya -->
              <a href="{{ route('berita.show', $item->id) }}" class="btn-selengkapnya">
                Selengkapnya
              </a>
            </div>
          </div>
        @empty
          <div class="no-berita">Belum ada berita.</div>
        @endforelse
      </div>
    </div>

    <!-- Selengkapnya global -->
    <div class="info-footer mt-2" style="padding:20px; text-align:right;">
      <a href="{{ route('berita.index') }}" class="selengkapnya-link">
        Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- Artikel -->
<section class="artikel-terkini" data-aos="fade-up">
  <h2 class="judul-artikel">ARTIKEL TERKINI</h2>
  <div class="slider-wrapper">
    <div class="slider-btn prev artikel-prev">&#10094;</div>
    <div class="slider-btn next artikel-next">&#10095;</div>

    <div class="swiper artikel-swiper">
      <div class="swiper-wrapper">
        @php
          // Filter artikel yang dipublish dan batasi maksimal 7
          $artikelPublished = $artikel->filter(fn($a) => $a->is_published)->take(7);
        @endphp

        @forelse ($artikelPublished as $item)
          <div class="swiper-slide">
            <div class="card-artikel">
              @if($item->gambar)
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
              @else
                <img src="{{ asset('img/no-image.png') }}" alt="{{ $item->judul }}">
              @endif

              <p class="tanggal">
                <i class="fa fa-calendar-alt me-1"></i>
                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
              </p>

              <h4>{{ $item->judul }}</h4>

              <p class="excerpt">
                {{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 100, '...') }}
              </p>

              <a href="{{ route('artikel.show', $item->id) }}" class="btn-selengkapnya">
                Selengkapnya
              </a>
            </div>
          </div>
        @empty
          <div class="no-artikel">Belum ada artikel.</div>
        @endforelse
      </div>
    </div>

    <div class="info-footer mt-2" style="padding:20px; text-align:right;">
      <a href="{{ route('artikel.index') }}" class="selengkapnya-link">
        Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>


<!-- Photo Activities Section -->
<div id="galeri-data" 
     data-galeri='@json($galeriJs->where("is_published", true)->values())'></div>

<div class="photo-section">
  <h2 class="section-title">FOTO KEGIATAN</h2>

  @php
    $galeriPublished = $galeri->filter(fn($g) => $g->is_published);
  @endphp

  @if($galeriPublished->count() > 0)
    <div class="slider-wrapper">
      <div class="slider-btn prev photo-prev">&#10094;</div>
      <div class="slider-btn next photo-next">&#10095;</div>

      <div class="photo-grid">
        @foreach($galeriPublished->take(4) as $index => $item)
          <div class="photo-item photo">
            <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->judul }}">
            <div class="photo-overlay">
              <div class="photo-title">{{ $item->judul }}</div>
              <div class="photo-date">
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
    <div class="foto-footer mt-2" style="padding:5px 0; text-align:right;">
      <a href="{{ route('galeri.index') }}" class="selengkapnya-link">
        Selengkapnya <i class="fas fa-arrow-right"></i>
      </a>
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
    <!-- Judul Section -->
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
            @foreach($videos->skip(1)->take(5) as $video) <!-- batasi 5 video -->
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
                setTimeout(() => el.classList.add("show"), index * 150);
            }
        });
    }

    window.addEventListener("scroll", checkScroll);
    checkScroll();
}

// =========================
// SCROLL TO TOP BUTTON
// =========================
function initScrollToTop() {
    const scrollBtn = document.getElementById('scrollToTopBtn');
    if (!scrollBtn) return;

    window.addEventListener('scroll', () => {
        scrollBtn.style.display = (window.scrollY > 300) ? 'flex' : 'none';
    });

    scrollBtn.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// =========================
// HERO IMAGE SLIDER
// =========================
function initHeroSlider() {
    const heroDataEl = document.getElementById('hero-data');
    const imgEl = document.getElementById('hero-image');
    if (!heroDataEl || !imgEl) return;

    let heroImages = [];
    try {
        heroImages = JSON.parse(heroDataEl.dataset.images);
    } catch(e) {
        console.error('JSON parse error for hero images:', e);
        return;
    }
    if (!heroImages.length) return;

    let idx = 0;
    imgEl.src = heroImages[0];
    imgEl.style.opacity = 1;

    setInterval(() => {
        idx = (idx + 1) % heroImages.length;
        imgEl.style.opacity = 0;
        setTimeout(() => {
            imgEl.src = heroImages[idx];
            imgEl.onload = () => imgEl.style.opacity = 1;
        }, 500);
    }, 5000);
}

// =========================
// MODAL FUNCTIONS (MAKLUMAT, PENGUMUMAN & AGENDA)
// =========================
function initModals() {
    // ---------- Modal Maklumat ----------
    const maklumat = document.getElementById('maklumatModal');
    if (maklumat) {
        const closeBtn = maklumat.querySelector('.popup-close');
        maklumat.style.display = 'flex';
        closeBtn?.addEventListener('click', () => maklumat.style.display = 'none');
        maklumat.addEventListener('click', e => {
            if (e.target === maklumat) maklumat.style.display = 'none';
        });

        // Slider Maklumat
        const slider = document.getElementById('customSlider');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const indicators = document.querySelectorAll('.indicator');
        const slides = document.querySelectorAll('.slider-item');

        let currentSlide = 0;
        let isAnimating = false;

        function updateSlider() {
            if (!slider || isAnimating) return;
            isAnimating = true;
            const translateValue = -(currentSlide * 100);
            slider.style.transform = `translateX(${translateValue}%)`;
            indicators.forEach((ind, i) => ind.classList.toggle('active', i === currentSlide));
            setTimeout(() => isAnimating = false, 600);
        }

        function goToSlide(idx) { if (idx >= 0 && idx < slides.length && idx !== currentSlide) { currentSlide = idx; updateSlider(); } }
        function nextSlide() { if (!isAnimating) { currentSlide = (currentSlide + 1) % slides.length; updateSlider(); } }
        function prevSlide() { if (!isAnimating) { currentSlide = (currentSlide - 1 + slides.length) % slides.length; updateSlider(); } }

        prevBtn?.addEventListener('click', e => { e.preventDefault(); prevSlide(); });
        nextBtn?.addEventListener('click', e => { e.preventDefault(); nextSlide(); });
        indicators.forEach((ind, i) => ind.addEventListener('click', e => { e.preventDefault(); goToSlide(i); }));
        document.addEventListener('keydown', e => {
            if (maklumat.style.display === 'block') {
                if (e.key === 'ArrowLeft') prevSlide();
                if (e.key === 'ArrowRight') nextSlide();
            }
        });

        document.querySelectorAll('.maklumat-trigger').forEach(btn => {
            btn.addEventListener('click', e => {
                e.preventDefault();
                maklumat.style.display = 'block';
                document.body.style.overflow = 'hidden';
                setTimeout(updateSlider, 100);
            });
        });

        function closeMaklumatModal() {
            maklumat.style.display = 'none';
            document.body.style.overflow = 'auto';
            currentSlide = 0; isAnimating = false;
            setTimeout(updateSlider, 100);
        }

        closeBtn?.addEventListener('click', closeMaklumatModal);
        window.addEventListener('click', e => { if (e.target === maklumat) closeMaklumatModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && maklumat.style.display === 'block') closeMaklumatModal(); });

        updateSlider();
    }

    // ---------- Modal Pengumuman & Agenda ----------
    const infoModal = document.getElementById('infoModal');
    const infoCloseBtn = infoModal?.querySelector('.close');
    const imageContainer = document.getElementById('infoModalGambar');

    document.querySelectorAll('.info-trigger').forEach(el => {
        el.addEventListener('click', e => {
            e.preventDefault();
            const title = el.dataset.title || 'Judul tidak tersedia';
            const tanggal = el.dataset.tanggal || 'Tanggal tidak tersedia';
            const body = el.dataset.body || 'Deskripsi tidak tersedia';
            const gambar = el.dataset.gambar || '';

            document.getElementById('infoModalLabel').textContent = title;
            document.getElementById('infoModalTanggal').textContent = tanggal;
            document.getElementById('infoModalBody').innerHTML = body;

            if (gambar.trim() !== '') {
                imageContainer.innerHTML = `<img src="${gambar}" alt="${title}" style="max-width:100%; height:auto; border-radius:10px;">`;
                imageContainer.style.display = 'block';
            } else {
                imageContainer.innerHTML = '';
                imageContainer.style.display = 'none';
            }

            infoModal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        });
    });

    infoCloseBtn?.addEventListener('click', () => { infoModal.style.display = 'none'; document.body.style.overflow = ''; });
    window.addEventListener('click', e => { if (e.target === infoModal) { infoModal.style.display = 'none'; document.body.style.overflow = ''; } });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && infoModal.style.display === 'flex') { infoModal.style.display = 'none'; document.body.style.overflow = ''; } });
}

// =========================
// SWIPER INITIALIZATION
// =========================
function initSwipers() {
    const beritaSwiper = new Swiper(".berita-swiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        navigation: { nextEl: ".berita-next", prevEl: ".berita-prev" },
        breakpoints: { 320:{slidesPerView:1},480:{slidesPerView:1},768:{slidesPerView:2},1024:{slidesPerView:3},1200:{slidesPerView:4} }
    });

    const artikelSwiper = new Swiper(".artikel-swiper", {
        slidesPerView: 4,
        spaceBetween: 20,
        navigation: { nextEl: ".artikel-next", prevEl: ".artikel-prev" },
        breakpoints: { 320:{slidesPerView:1},480:{slidesPerView:1},768:{slidesPerView:2},1024:{slidesPerView:3},1200:{slidesPerView:4} }
    });
}

// =========================
// VIDEO SECTION
// =========================
function initVideoSection() {
    const mainVideo = document.getElementById('main-video');
    const mainOverlay = document.querySelector('.video-main .video-overlay');
    const videoItems = Array.from(document.querySelectorAll('.video-item'));

    videoItems.forEach(item => {
        item.addEventListener('click', () => {
            const clickedUrl = item.dataset.video;
            const clickedTitle = item.querySelector('.video-title').innerText;
            const clickedDate = item.querySelector('.video-date').innerText;
            const clickedImgSrc = item.querySelector('img').src;
            if (!clickedUrl || !mainVideo) return;

            const currentMainUrl = mainVideo.src;
            const currentMainTitle = mainOverlay.querySelector('.video-title').innerText;
            const currentMainDate = mainOverlay.querySelector('.video-date').innerText;
            const currentMainImgSrc = 'https://img.youtube.com/vi/' + currentMainUrl.split('/embed/')[1].split('?')[0] + '/hqdefault.jpg';

            mainVideo.src = clickedUrl + '?autoplay=1';
            mainOverlay.querySelector('.video-title').innerText = clickedTitle;
            mainOverlay.querySelector('.video-date').innerText = clickedDate;

            item.dataset.video = currentMainUrl.replace('?autoplay=1','');
            item.querySelector('.video-title').innerText = currentMainTitle;
            item.querySelector('.video-date').innerText = currentMainDate;
            item.querySelector('img').src = currentMainImgSrc;

            document.querySelectorAll('.video-item.active').forEach(a => a.classList.remove('active'));
            item.classList.add('active');
        });
    });
}

// =========================
// PHOTO SECTION
// =========================
function initPhotoSection() {
    const photoGrid = document.querySelector('.photo-grid');
    if (!photoGrid) return;

    const items = Array.from(photoGrid.children);
    let currentIndex = 0;
    const itemsPerPage = 4;
    const totalPages = Math.ceil(items.length / itemsPerPage);

    function updatePhotoGrid() {
        items.forEach((item, idx) => {
            const page = Math.floor(idx / itemsPerPage);
            item.style.display = (page === currentIndex) ? 'block' : 'none';
        });
    }

    const prevBtn = document.querySelector('.photo-prev');
    const nextBtn = document.querySelector('.photo-next');

    if (prevBtn && nextBtn && totalPages > 1) {
        prevBtn.style.display = 'block'; 
        nextBtn.style.display = 'block';
        prevBtn.addEventListener('click', () => { 
            currentIndex = (currentIndex - 1 + totalPages) % totalPages; 
            updatePhotoGrid(); 
        });
        nextBtn.addEventListener('click', () => { 
            currentIndex = (currentIndex + 1) % totalPages; 
            updatePhotoGrid(); 
        });
    } else {
        prevBtn?.style.setProperty('display','none'); 
        nextBtn?.style.setProperty('display','none');
    }

    updatePhotoGrid();

    // =========================
    // MODAL POPUP
    // =========================
    const modal = document.getElementById('photoModal');
    const modalImg = document.getElementById('modalImage');
    const modalTitle = document.getElementById('modalTitle');
    const modalDate = document.getElementById('modalDate');
    const closeBtn = modal.querySelector('.close-btn');

    items.forEach(item => {
        item.addEventListener('click', () => {
            const img = item.querySelector('img');
            const title = item.querySelector('.photo-title').textContent;
            const date = item.querySelector('.photo-date').textContent;

            modalImg.src = img.src;
            modalTitle.textContent = title;
            modalDate.textContent = date;

            modal.style.display = 'flex';
        });
    });

    closeBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });

    // Tutup modal kalau klik di luar gambar
    modal.addEventListener('click', (e) => {
        if (e.target === modal) modal.style.display = 'none';
    });
}

// =========================
// VISITOR STATISTICS
// =========================
class VisitorStats {
    constructor() { this.isAnimating = {}; }

    animateNumber(elementId, targetNumber) {
        const element = document.getElementById(elementId);
        if (!element || this.isAnimating[elementId]) return;

        this.isAnimating[elementId] = true;
        const startNumber = 0, duration = 1500;
        const startTime = performance.now();

        const animate = (time) => {
            const progress = Math.min((time - startTime) / duration, 1);
            const easeOutQuart = 1 - Math.pow(1 - progress, 4);
            element.textContent = Math.round(startNumber + (targetNumber - startNumber) * easeOutQuart).toLocaleString('id-ID');
            if (progress < 1) requestAnimationFrame(animate);
            else this.isAnimating[elementId] = false;
        };
        requestAnimationFrame(animate);
    }

    async recordVisitor() {
        if (!sessionStorage.getItem('visitor_recorded')) {
            try {
                const response = await fetch('/visitor/record', {
                    method:'POST',
                    headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' },
                    body: JSON.stringify({ page: window.location.pathname })
                });
                const result = await response.json();
                if (result.success) sessionStorage.setItem('visitor_recorded','true');
            } catch(e) { console.error('Visitor recording error:', e); }
        }
    }

    async fetchStats() {
        try {
            const response = await fetch('/visitor/stats');
            if (response.ok) return await response.json();
        } catch(e) { console.error('Stats fetch error:', e); }
        return { today:0, month:0, year:0 };
    }

    async initialize() {
        await this.recordVisitor();
        const stats = await this.fetchStats();
        this.animateNumber('today-count', stats.today || 0);
        setTimeout(() => this.animateNumber('month-count', stats.month || 0), 300);
        setTimeout(() => this.animateNumber('year-count', stats.year || 0), 600);
    }
}

document.addEventListener("DOMContentLoaded", () => new VisitorStats().initialize());

// =========================
// LIVECHAT WIDGET
// =========================
(function() {
    const s1 = document.createElement('script');
    s1.async = true;
    s1.src = 'https://livechat.ocaindonesia.co.id/widget-min.js';
    s1.setAttribute('license','67625b51abfc560021e956e1');
    document.getElementsByTagName('script')[0].parentNode.insertBefore(s1, document.getElementsByTagName('script')[0]);
})();
</script>


</body> 
</html>
