@php
use App\Models\Tentang;
use App\Models\Medsos;
use App\Models\Kontak;

// Ambil data Tentang terbaru
$tentang = Tentang::latest()->first();

// Ambil semua media sosial terbaru
$medsos = Medsos::latest()->get();

// Ambil semua kontak dan kelompokkan berdasarkan tipe
$kontak = Kontak::all();
$kontakTipe = $kontak->keyBy('tipe');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>DPMPTSP Kota Cimahi — Footer</title>

  <!-- Font: Poppins -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- CSS -->
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
</head>
<body>

<footer class="footer" role="contentinfo">
  <div class="footer-content">
    
    <!-- Tentang Kami -->
    <div class="footer-col">
      <h5>TENTANG KAMI</h5>
      {!! $tentang->deskripsi ?? '<span class="text-muted">Belum ada data Tentang Kami</span>' !!}

      <p class="social-title">Media Sosial</p>
      <div class="social-icons" aria-label="Media sosial">
        @forelse($medsos as $item)
          @php
            $icon = match(strtolower($item->tipe)) {
              'facebook' => 'fa-facebook-f',
              'instagram' => 'fa-instagram',
              'youtube' => 'fa-youtube',
              'twitter', 'x' => 'fa-x-twitter',
              default => 'fa-globe',
            };
          @endphp
          <a href="{{ $item->link }}" target="_blank" rel="noopener" aria-label="{{ $item->tipe }}">
            <i class="fa-brands {{ $icon }}"></i>
          </a>
        @empty
          <span class="text-muted">Belum ada Media Sosial</span>
        @endforelse
      </div>
    </div>

    <!-- Lokasi Kami -->
    <div class="footer-col">
      <h5>LOKASI KAMI</h5>
      <a href="https://maps.google.com/?q=-6.8827956,107.5614645" target="_blank" rel="noopener noreferrer" style="display:block;">
        <iframe
          class="footer-map"
          title="Peta Mal Pelayanan Publik"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63392.35960927185!2d107.5588896!3d-6.8827956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e503b2cc0e5f%3A0x4b9960b40ccca083!2sMal+pelayanan+publik!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
          allowfullscreen
          style="width:100%; height:200px; border:0;">
        </iframe>
      </a>
    </div>



    <!-- Kontak Kami -->
    <div class="footer-col">
      <h5>KONTAK KAMI</h5>

      @if(isset($kontakTipe['lokasi']))
        <div class="contact-item">
          <i class="fa-solid fa-map-marker-alt"></i>
          <a href="https://www.google.com/maps/place/Mal+pelayanan+publik/@-6.8827956,107.5588896,17z/data=!4m14!1m7!3m6!1s0x2e68e503b2cc0e5f:0x4b9960b40ccca083!2sMal+pelayanan+publik!8m2!3d-6.8827956!4d107.5614645!16s%2Fg%2F11h_d757b_!3m5!1s0x2e68e503b2cc0e5f:0x4b9960b40ccca083!8m2!3d-6.8827956!4d107.5614645!16s%2Fg%2F11h_d757b_?hl=id&entry=ttu&g_ep=EgoyMDI1MDgzMC4wIKXMDSoASAFQAw%3D%3D" target="_blank" rel="noopener noreferrer">
            {!! $kontakTipe['lokasi']->deskripsi !!}
          </a>
        </div>
      @endif

      @if(isset($kontakTipe['telepon']))
        <div class="contact-item">
          <i class="fa-solid fa-phone"></i>
          <span>{!! $kontakTipe['telepon']->deskripsi !!}</span>
        </div>
      @endif

      @if(isset($kontakTipe['web']))
        <div class="contact-item">
          <i class="fa-solid fa-globe"></i>
          <a href="{{ $kontakTipe['web']->deskripsi }}" target="_blank" rel="noopener">
            {!! $kontakTipe['web']->deskripsi !!}
          </a>
        </div>
      @endif

      @if(isset($kontakTipe['email']))
        <div class="contact-item">
          <i class="fa-solid fa-envelope"></i>
          <span>{!! $kontakTipe['email']->deskripsi !!}</span>
        </div>
      @endif

      @if(isset($kontakTipe['jam']))
        <div class="contact-item">
          <i class="fa-solid fa-clock"></i>
          <span>{!! $kontakTipe['jam']->deskripsi !!}</span>
        </div>
      @endif
    </div>
  </div>

  <div class="footer-bottom">
    © DPMPTSP Kota Cimahi 2025
  </div>
</footer>

</body>
</html>
