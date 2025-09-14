<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nilai IKM</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/NilaiIKM.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
    <!-- Navbar -->
    @include('layouts.navbar')

<section class="nilaiIKM-section">
  <div class="judul-wrapper">
    <span class="garis"></span>
    <h2 class="judul">NILAI IKM</h2>
    <span class="garis"></span>
  </div>

  <div class="content-wrapper">
    <div class="chart-container">
      <iframe 
        src="https://docs.google.com/spreadsheets/d/e/2PACX-1vSsJFeT2A8AxWfS1eJnuQ80-LeLM3Dy_HMM85j7R65x5iev-6P5R2p31a9NPGOe1xAbjYspStYGktNt/pubchart?oid=1496605127&amp;format=interactive" 
        scrolling="no">
      </iframe>

      <!-- Tombol Sekarang di Dalam -->
      <div class="button-container">
        <a href="https://drive.cimahikota.go.id/s/STbqaqp3iyY7cW7" 
           class="ikm-button" target="_blank">
          <i class="fas fa-poll"></i> Survei Kepuasan Masyarakat
        </a>
        <a href="#" class="ikm-button" target="_blank">
          <i class="fas fa-shield-alt"></i> Survei Persepsi Anti Korupsi
        </a>
      </div>
    </div>
  </div>
</section>


<!-- Tambah Font Awesome -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js" crossorigin="anonymous"></script>


    <!-- Footer -->
    @include('layouts.footer')
</body>
</html>
