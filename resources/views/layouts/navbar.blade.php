@php
    use App\Models\Header;
    $logo_kiri = Header::where('judul', 'logo_kiri')->first();
    $logo_kanan = Header::where('judul', 'logo_kanan')->first();
@endphp

<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}"> 
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<!-- Desktop Navbar -->
<header class="header">
  <div class="logo-left">
    @if($logo_kiri && $logo_kiri->file)
      <img src="{{ asset('storage/'.$logo_kiri->file) }}" class="logo me-2">
    @endif

    @if($logo_kiri && $logo_kiri->deskripsi)
      <span class="logo-title">{!! $logo_kiri->deskripsi !!}</span>
    @endif
  </div>

  @if($logo_kanan && $logo_kanan->file)
    <div class="logo-right">
      <img src="{{ asset('storage/'.$logo_kanan->file) }}" class="logo-kanan">
    </div>
  @endif
</header>


<nav class="nav">
  <ul>
    <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Beranda</a></li>

    <li>
      <a href="#"><i class="fas fa-user"></i> Profil</a>
      <ul>
        <li><a href="{{ route('sejarah') }}">Sejarah</a></li>
        <li><a href="{{ route('profil') }}">Profil</a></li>
        <li><a href="{{ route('visimisi') }}">Visi dan Misi</a></li>
        <li><a href="{{ route('tupoksi') }}">Tupoksi</a></li>
        <li><a href="{{ route('struktur') }}">Struktur Organisasi</a></li>
        <li><a href="{{ route('maklumat') }}">Maklumat</a></li>
        <li><a href="{{ route('NilaiIKM') }}">Nilai IKM</a></li>
      </ul>
    </li>

    <li>
      <a href="#"><i class="fas fa-file-alt"></i> Perizinan</a>
      <ul>
        <li><a href="{{ route('jenislayanan') }}">Jenis Layanan dan Persyaratan</a></li>
        <li><a href="{{ route('dashboardperizinan') }}">Dashboard Perizinan</a></li>
        <li><a href="{{ route('sop') }}">SP dan SOP</a></li>
        <li><a href="{{ route('regulasi') }}">Regulasi</a></li>
        <li><a href="{{ route('penghargaan') }}">Penghargaan</a></li>
        <li><a href="{{ route('asnteladan') }}">ASN Teladan</a></li>
      </ul>
    </li>

    <li>
      <a href="#"><i class="fas fa-info-circle"></i> Informasi</a>
      <ul>
        <li><a href="{{ route('pengumuman.index') }}">Pengumuman</a></li>
        <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
        <li><a href="{{ route('berita.index') }}">Berita</a></li>
        <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
        <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
        <li><a href="{{ route('video.index') }}">Video</a></li>
      </ul>
    </li>

    <li>
      <a href="#"><i class="fas fa-chart-line"></i> Penanaman Modal</a>
      <ul>
        <li><a href="#">Perkembangan Investasi Kota Cimahi</a></li>
        <li><a href="{{ route('sitampan') }}">Produk Unggulan Kota Cimahi</a></li>
        <li><a href="#">Peta Investasi</a></li>
      </ul>
    </li>

    <li>
      <a href="#"><i class="fas fa-comments"></i> Pengaduan</a>
      <ul>
        <li><a href="{{ route('mekanisme') }}">Mekanisme dan Sarana</a></li>
      </ul>
    </li>
  </ul>
</nav>

<!-- Mobile Navbar -->
<div class="mobile-navbar">
  <div class="mobile-navbar-content">
    <img src="{{ asset('img/logo_dpmptsp.png') }}" alt="Logo DPMPTSP" class="mobile-logo">
    <div class="hamburger" onclick="toggleSidebar()">
      <i class="fas fa-bars"></i>
    </div>
  </div>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
  <div class="sidebar-header">
    <h3>Menu</h3>
    <div class="sidebar-close" onclick="toggleSidebar()">
      <i class="fas fa-times"></i>
    </div>
  </div>
  <div class="sidebar-menu">
    <ul>
      <li><a href="{{ url('/') }}"><i class="fa-solid fa-house"></i> Beranda</a></li>
      
      <li class="has-dropdown" onclick="toggleDropdown(this)">
        <a href="#"><i class="fas fa-user"></i> Profil</a>
        <ul class="sidebar-dropdown">
          <li><a href="{{ route('sejarah') }}">Sejarah</a></li>
          <li><a href="{{ route('profil') }}">Profil</a></li>
          <li><a href="{{ route('visimisi') }}">Visi dan Misi</a></li>
          <li><a href="{{ route('tupoksi') }}">Tupoksi</a></li>
          <li><a href="{{ route('struktur') }}">Struktur Organisasi</a></li>
          <li><a href="{{ route('maklumat') }}">Maklumat</a></li>
          <li><a href="#">Nilai IKM</a></li>
        </ul>
      </li>

      <li class="has-dropdown" onclick="toggleDropdown(this)">
        <a href="#"><i class="fas fa-file-alt"></i> Perizinan</a>
        <ul class="sidebar-dropdown">
          <li><a href="{{ route('jenislayanan') }}">Jenis Layanan dan Persyaratan</a></li>
          <li><a href="{{ route('dashboardperizinan') }}">Dashboard Perizinan</a></li>
          <li><a href="{{ route('sop') }}">SP dan SOP</a></li>
          <li><a href="{{ route('regulasi') }}">Regulasi</a></li>
          <li><a href="{{ route('penghargaan') }}">Penghargaan</a></li>
          <li><a href="{{ route('asnteladan') }}">ASN Teladan</a></li>
        </ul>
      </li>

      <li class="has-dropdown" onclick="toggleDropdown(this)">
        <a href="#"><i class="fas fa-info-circle"></i> Informasi</a>
        <ul class="sidebar-dropdown">
          <li><a href="{{ route('pengumuman.index') }}">Pengumuman</a></li>
          <li><a href="{{ route('artikel.index') }}">Artikel</a></li>
          <li><a href="{{ route('berita.index') }}">Berita</a></li>
          <li><a href="{{ route('agenda.index') }}">Agenda</a></li>
          <li><a href="{{ route('galeri.index') }}">Galeri</a></li>
          <li><a href="{{ route('video.index') }}">Video</a></li>
        </ul>
      </li>

      <li class="has-dropdown" onclick="toggleDropdown(this)">
        <a href="#"><i class="fas fa-chart-line"></i> Penanaman Modal</a>
        <ul class="sidebar-dropdown">
          <li><a href="#">Perkembangan Investasi Kota Cimahi</a></li>
          <li><a href="{{ route('sitampan') }}">Produk Unggulan Kota Cimahi</a></li>
          <li><a href="#">Peta Investasi</a></li>
        </ul>
      </li>

      <li class="has-dropdown" onclick="toggleDropdown(this)">
        <a href="#"><i class="fas fa-comments"></i> Pengaduan</a>
        <ul class="sidebar-dropdown">
          <li><a href="{{ route('mekanisme') }}">Mekanisme dan Sarana</a></li>
        </ul>
      </li>
    </ul>
  </div>
</div>


<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<script>
// Lost Navbar 
const header = document.querySelector('.header');
  const nav = document.querySelector('.nav');

  let timeout = null;

  function hideNavbar() {
    if (window.scrollY > 100) {
      header.classList.add('hide');
      nav.classList.add('hide');
    }
  }

  function showNavbar() {
    header.classList.remove('hide');
    nav.classList.remove('hide');
  }

  window.addEventListener('scroll', () => {
    showNavbar();
    clearTimeout(timeout);
    timeout = setTimeout(hideNavbar, 3000);
  });

  timeout = setTimeout(hideNavbar, 3000);
  
// Sidebar functionality
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  
  if (sidebar.classList.contains('open')) {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
  } else {
    sidebar.classList.add('open');
    overlay.classList.add('active');
  }
}

function toggleDropdown(element) {
  element.classList.toggle('open');
}

// Close sidebar when clicking outside
document.addEventListener('click', function(event) {
  const sidebar = document.getElementById('sidebar');
  const hamburger = document.querySelector('.hamburger');
  
  if (!sidebar.contains(event.target) && !hamburger.contains(event.target) && sidebar.classList.contains('open')) {
    toggleSidebar();
  }
});

// Handle window resize
window.addEventListener('resize', function() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  
  if (window.innerWidth > 768 && sidebar.classList.contains('open')) {
    sidebar.classList.remove('open');
    overlay.classList.remove('active');
  }
});
</script>