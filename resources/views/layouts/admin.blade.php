<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<style>
    body {
      background-color: #f1f3f6;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 0;
      overflow-x: hidden;
    }

    /* NAVBAR - Fixed positioning */
    .navbar-wrapper {
      background-color: #2c3e50;
      color: white;
      padding: 10px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: fixed;
      width: 100%;
      top: 0;
      left: 0;
      height: 60px;
      z-index: 1100;
      box-sizing: border-box;
    }

    .navbar-wrapper .left-title {
      font-weight: bold;
      font-size: 18px;
    }

    .navbar-wrapper .right-content {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .btn-logout {
      padding: 4px 10px;
      font-size: 13px;
    }

    /* Mobile hamburger menu */
    .mobile-menu-toggle {
      display: none;
      background: none;
      border: none;
      color: white;
      font-size: 20px;
      cursor: pointer;
    }

    /* Layout container with proper spacing */
    .layout-container {
      display: flex;
      margin-top: 60px;
      min-height: calc(100vh - 60px);
    }

    /* SIDEBAR - Fixed positioning */
    .sidebar {
      background-color: #5c6881;
      color: white;
      height: calc(100vh - 60px);
      padding: 15px 10px;
      font-size: 15px;
      width: 220px;
      position: fixed;
      top: 60px;
      left: 0;
      overflow-y: auto;
      overflow-x: hidden;
      z-index: 1000;
      transition: transform 0.3s ease;
    }

    .sidebar.mobile-hidden {
      transform: translateX(-100%);
    }

    .sidebar-header {
      display: flex;
      align-items: center;
      margin-bottom: 15px;
    }

    .sidebar-header img {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      margin-right: 10px;
      object-fit: cover;
      display: block;
    }

    .sidebar-header div {
      display: flex;
      flex-direction: column;
      justify-content: center;
    }

    .sidebar-header small {
      color: #b8f7b8;
      font-weight: bold;
    }

    .sidebar .nav-link {
      color: white;
      font-size: 15px;
      padding: 7px 12px;
      word-wrap: break-word;
    }

    .sidebar .nav-link:hover {
      background-color: #6c7a96;
      border-radius: 5px;
    }

    .sidebar ul.nav > li {
      position: relative;
    }

    .submenu {
      position: absolute;
      top: 100%;
      left: 0;
      background-color: #e8ecf4;
      border: 1px solid #ccc;
      border-radius: 5px;
      padding: 5px 0;
      width: 200px;
      display: none;
      z-index: 1001;
    }

    .submenu ul {
      background-color: #e8ecf49b;
      padding: 0;
      margin: 0;
    }

    .submenu ul li {
      list-style: none;
    }

    .submenu ul li a {
      display: block;
      padding: 6px 12px;
      text-decoration: none;
      color: black !important;
      font-size: 13px;
      border-radius: 3px;
      word-wrap: break-word;
    }

    .submenu ul li a:hover {
      background-color: #495057;
      color: white !important;
    }

    .search-container {
      position: relative;
      width: 100%;
    }

    .form-control.search {
      font-size: 13px;
      padding: 6px 30px 6px 10px;
      margin-bottom: 8px;
      background-color: #2c3e50;
      color: white;
      border: none;
      height: 32px;
      border-radius: 4px;
      width: 100%;
      box-sizing: border-box;
    }

    .form-control.search::placeholder {
      color: #ccc;
    }

    .search-icon {
      position: absolute;
      top: 50%;
      right: 10px;
      transform: translateY(-50%);
      color: #ccc;
      font-size: 14px;
      pointer-events: none;
    }

    .main-navigation-label {
      background-color: #757e92ff;
      font-size: 12px;
      font-weight: bold;
      color: rgba(255, 255, 255, 0.5);
      margin: 5px 0;
      padding: 5px 15px;
      border-radius: 0;
      width: 100%;
      box-sizing: border-box;
      cursor: default;
    }

    /* MAIN CONTENT - Responsive margins */
    .main-content {
      flex-grow: 1;
      padding: 20px;
      margin-left: 220px;
      min-height: calc(100vh - 60px);
      box-sizing: border-box;
      transition: margin-left 0.3s ease;
    }

    .section-title {
      color: black;
      font-size: 30px;
      margin-bottom: 20px;
    }

    .card-counter {
      background-color: #2c3e50;
      color: white;
      padding: 15px 20px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      height: 100%;
      margin-top: 0px;
      margin-bottom: 15px;
    }

    .icon-box {
      font-size: 28px;
      padding-right: 15px;
      border-right: 1px solid rgba(255, 255, 255, 0.3);
      margin-right: 15px;
      color: #ffffff;
    }

    .content-box h4 {
      margin: 0;
      font-size: 22px;
    }

    .content-box p {
      margin: 0;
      font-size: 14px;
      color: #ccc;
    }

    /* Card grid layout */
    .row {
      margin: 0 -8px;
    }

    .col-md-3 {
      padding: 0 8px;
      margin-bottom: 16px;
    }

    /* Mobile overlay */
    .mobile-overlay {
      display: none;
      position: fixed;
      top: 60px;
      left: 0;
      width: 100%;
      height: calc(100vh - 60px);
      background-color: rgba(0, 0, 0, 0.5);
      z-index: 999;
    }

    /* RESPONSIVE DESIGN */
    @media (max-width: 768px) {
      .navbar-wrapper .left-title {
        font-size: 16px;
      }

      .navbar-wrapper .right-content {
        gap: 10px;
      }

      .navbar-wrapper .right-content > div {
        display: none;
      }

      .mobile-menu-toggle {
        display: block;
      }

      .sidebar {
        transform: translateX(-100%);
        z-index: 1001;
      }

      .sidebar.mobile-visible {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
        padding: 15px;
      }

      .mobile-overlay.active {
        display: block;
      }

      .submenu {
        left: 0;
        top: 100%;
        width: 200px;
      }

      .section-title {
        font-size: 24px;
      }

      /* Smaller card styling for mobile */
      .card-counter {
        padding: 8px 12px;
        margin-bottom: 10px;
        height: auto;
        min-height: 60px;
      }

      .icon-box {
        font-size: 18px;
        padding-right: 8px;
        margin-right: 8px;
        border-right: 1px solid rgba(255, 255, 255, 0.3);
      }

      .content-box h4 {
        font-size: 16px;
      }

      .content-box p {
        font-size: 12px;
      }

      /* Make columns stack 2 per row on mobile */
      .col-md-3 {
        flex: 0 0 50%;
        max-width: 50%;
        padding: 0 4px;
        margin-bottom: 8px;
      }
    }

    @media (max-width: 480px) {
      .navbar-wrapper {
        padding: 10px 15px;
      }

      .navbar-wrapper .left-title {
        font-size: 14px;
      }

      .main-content {
        padding: 10px;
      }

      .sidebar {
        width: 200px;
      }

      .submenu {
        width: 200px;
      }

      .section-title {
        font-size: 20px;
      }

      /* Even smaller cards for very small screens */
      .card-counter {
        padding: 6px 10px;
        margin-bottom: 8px;
        min-height: 50px;
      }

      .icon-box {
        font-size: 16px;
        padding-right: 6px;
        margin-right: 6px;
        border-right: 1px solid rgba(255, 255, 255, 0.3);
      }

      .content-box h4 {
        font-size: 14px;
      }

      .content-box p {
        font-size: 11px;
      }

      /* Stack cards in single column on very small screens */
      .col-md-3 {
        flex: 0 0 100%;
        max-width: 100%;
        padding: 0 2px;
        margin-bottom: 6px;
      }
    }

    /* Scrollbar styling for sidebar */
    .sidebar::-webkit-scrollbar {
      width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
      background: #4a5568;
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: #718096;
      border-radius: 3px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
      background: #8a8a8a;
    }
    
    /* Untuk semua tabel yang ada di halaman admin */
table {
  width: 100% !important;
  table-layout: fixed !important; /* Kolom punya lebar tetap supaya tidak melebar */
  word-wrap: break-word;
  overflow-wrap: break-word;
  white-space: normal !important;
}

table th,
table td {
  max-width: 200px; /* batas lebar sel, bisa sesuaikan */
  vertical-align: middle;
}

table th:first-child,
table td:first-child,
table th:last-child,
table td:last-child {
  max-width: 80px;
  white-space: nowrap;
}

/* Agar div pembungkus tabel bisa scroll horizontal jika layar sempit */
.table-responsive {
  overflow-x: auto;
}

  </style>
</head>
<body>

<div class="navbar-wrapper">
  <button class="mobile-menu-toggle" onclick="toggleMobileSidebar()">
    <i class="fas fa-bars"></i>
  </button>
  <div class="left-title">DPMPTSPadmin</div>
  <div class="right-content">
    <div>Today : {{ \Carbon\Carbon::now()->format('d-m-Y') }}</div>
    <form action="{{ route('admin.logout') }}" method="POST">
      @csrf
      <button class="btn btn-danger">Logout</button>
    </form>
  </div>
</div>

<div class="mobile-overlay" onclick="closeMobileSidebar()"></div>

<div class="layout-container">

  <!-- SIDEBAR -->
  <div class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <a href="{{ route('admin.profile') }}">
        @php
          $admin = Auth::guard('admin')->user();
          $initial = strtoupper(substr($admin->name, 0, 1));
        @endphp

        @if($admin->photo)
          <img src="{{ asset('storage/' . $admin->photo) }}" alt="{{ $admin->name }}" style="margin-right:10px;">
        @else
          <div style="width:42px; height:42px; border-radius:50%; background-color:#6c7a96; color:white; display:flex; align-items:center; justify-content:center; font-weight:bold; margin-right:10px;">
            {{ $initial }}
          </div>
        @endif
      </a>
      <div>
        <strong>{{ Auth::guard('admin')->user()->name }}</strong>
        <small>● Online</small>
      </div>
    </div>

    <div class="search-container">
      <input type="text" class="form-control search" placeholder="Search...">
      <i class="fas fa-search search-icon"></i>
    </div>

    <div class="main-navigation-label">MAIN NAVIGATION</div>

    <ul class="nav flex-column">
      <li class="nav-item">
        <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-home me-2 text-white"></i> Beranda
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuProfilPublik"><i class="fas fa-user me-2 text-white"></i> Profil Publik ▾</a>
        <div class="submenu" id="menuProfilPublik">
          <ul class="nav flex-column">
            <li><a href="{{ route('admin.header.index') }}">Header dan Hero</a></li>
            <li><a href="{{ route('admin.tautan.index') }}">Tautan Terkait</a></li>
            <li><a href="{{ route('admin.footer.index') }}">Footer</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuProfil"><i class="fas fa-user me-2 text-white"></i> Profil ▾</a>
        <div class="submenu" id="menuProfil">
          <ul class="nav flex-column">
            <li><a href="{{ route('admin.sejarah.index') }}">Sejarah</a></li>
            <li><a href="{{ route('admin.profil.index') }}">Profil</a></li>
            <li><a href="{{ route('admin.tupoksi.index') }}">Tupoksi</a></li>
            <li><a href="{{ route('admin.visi_misi.index') }}">Visi dan Misi</a></li>
            <li><a href="{{ route('admin.struktur.index') }}">Struktur Organisasi</a></li>
            <li><a href="{{ route('admin.maklumat.index') }}">Maklumat</a></li>
            <li><a href="{{ route('admin.ikm.index') }}">Nilai IKM</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuInformasi"><i class="fas fa-info-circle me-2 text-white"></i> Informasi ▾</a>
        <div class="submenu" id="menuInformasi">
          <ul class="nav flex-column">
            <li><a href="{{ route('admin.pengumuman.index') }}">Pengumuman</a></li>
            <li><a href="{{ route('admin.artikel.index') }}">Artikel</a></li>
            <li><a href="{{ route('admin.berita.index') }}">Berita</a></li>
            <li><a href="{{ route('admin.agenda.index') }}">Agenda</a></li>
            <li><a href="{{ route('admin.galeri.index') }}">Galeri</a></li>
            <li><a href="{{ route('admin.video.index') }}">Video</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuPerizinan"><i class="fas fa-file-alt me-2 text-white"></i> Perizinan ▾</a>
        <div class="submenu" id="menuPerizinan">
          <ul class="nav flex-column">
            <li><a href="#">Pelayanan Online</a></li>
            <li><a href="{{ route('admin.jenis_layanan.index') }}">Jenis Layanan dan Persyaratan</a></li>
            <li><a href="#">Dashboard Perizinan</a></li>
            <li><a href="{{ route('admin.sop.index') }}">SP dan SOP</a></li>
            <li><a href="{{ route('admin.regulasi.index') }}">Regulasi</a></li>
            <li><a href="{{ route('admin.penghargaan.index') }}">Penghargaan</a></li>
            <li><a href="{{ route('admin.asn_teladan.index') }}">ASN Teladan</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuModal"><i class="fas fa-briefcase me-2 text-white"></i> Penanaman Modal ▾</a>
        <div class="submenu" id="menuModal">
          <ul class="nav flex-column">
            <li><a href="#">Perkembangan Investasi Kota Cimahi</a></li>
            <li><a href="#">Produk Unggulan Kota Cimahi</a></li>
            <li><a href="{{ route('admin.peta_investasi.index') }}">Peta Investasi</a></li>
          </ul>
        </div>
      </li>

      <li class="nav-item">
        <a class="nav-link menu-toggle text-white" data-target="menuPengaduan"><i class="fas fa-bullhorn me-2 text-white"></i> Pengaduan ▾</a>
        <div class="submenu" id="menuPengaduan">
          <ul class="nav flex-column">
            <li><a href="{{ route('admin.pengaduan.index') }}">Mekanisme dan Sarana</a></li>
          </ul>
        </div>
      </li>
    </ul>
  </div>

  <!-- MAIN CONTENT -->
  <div class="main-content">
    @yield('content')
  </div>

</div>

<!-- JS -->
<script>
  // Submenu toggle functionality
  document.querySelectorAll('.menu-toggle').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault();
      const targetId = this.getAttribute('data-target');
      const targetMenu = document.getElementById(targetId);

      document.querySelectorAll('.submenu').forEach(menu => {
        if (menu !== targetMenu) menu.style.display = 'none';
      });

      targetMenu.style.display = (targetMenu.style.display === 'block') ? 'none' : 'block';
    });
  });

  // Close submenus when clicking outside sidebar
  document.addEventListener('click', function (e) {
    const sidebar = document.querySelector('.sidebar');
    if (!sidebar.contains(e.target)) {
      document.querySelectorAll('.submenu').forEach(menu => {
        menu.style.display = 'none';
      });
    }
  });

  // Mobile sidebar functionality
  function toggleMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.mobile-overlay');
    
    if (sidebar.classList.contains('mobile-visible')) {
      closeMobileSidebar();
    } else {
      sidebar.classList.add('mobile-visible');
      sidebar.classList.remove('mobile-hidden');
      overlay.classList.add('active');
    }
  }

  function closeMobileSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.querySelector('.mobile-overlay');
    
    sidebar.classList.remove('mobile-visible');
    sidebar.classList.add('mobile-hidden');
    overlay.classList.remove('active');
    
    // Close all submenus
    document.querySelectorAll('.submenu').forEach(menu => {
      menu.style.display = 'none';
    });
  }

  // Handle window resize
  window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.querySelector('.mobile-overlay');
      
      sidebar.classList.remove('mobile-visible', 'mobile-hidden');
      overlay.classList.remove('active');
    }
  });

  // Initialize mobile state
  document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 768) {
      document.getElementById('sidebar').classList.add('mobile-hidden');
    }
  });

  document.querySelector('.search').addEventListener('input', function() {
  const filter = this.value.toLowerCase();
  const navItems = document.querySelectorAll('.sidebar ul.nav li.nav-item, .submenu ul li');

  navItems.forEach(item => {
    const text = item.textContent.toLowerCase();
    if (text.includes(filter)) {
      item.style.display = '';
    } else {
      item.style.display = 'none';
    }
  });
});

</script>

</body>
</html>