@php
    use App\Models\Tentang;

    // Ambil data Tentang terbaru
    $tentang = Tentang::latest()->first();
@endphp

@php
    use App\Models\Medsos;

    // Ambil semua media sosial terbaru
    $medsos = Medsos::latest()->get();
@endphp

@php
    use App\Models\Kontak;

    // Ambil semua kontak
    $kontak = Kontak::all();

    // Kelompokkan berdasarkan tipe supaya mudah diakses
    $kontakTipe = $kontak->keyBy('tipe');
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>DPMPTSP Kota Cimahi — Footer</title>

  <!-- Font: Poppins (opsional) -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet" />

  <!-- Font Awesome (ikon) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- style -->
  <link rel="stylesheet" href="{{ asset('css/footer.css') }}"> 

</head>
<body>

<footer class="footer" role="contentinfo">
  <div class="footer-content">
    
<!-- Tentang Kami -->
<div class="footer-col">
      <h5>TENTANG KAMI</h5>
      <p>{{ $tentang->deskripsi ?? 'Belum ada data Tentang Kami' }}</p>

      <p class="social-title">Media Sosial</p>
<div class="social-icons" aria-label="Media sosial">
    @forelse($medsos as $item)
        @php
            // Sesuaikan ikon berdasarkan tipe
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
      <iframe
        title="Peta DPMPTSP Kota Cimahi"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63392.35960927185!2d107.5198394!3d-6.8856789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e57deea2cc07%3A0x9c3e1e99e541b00f!2sDPMPTSP%20Kota%20Cimahi!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen>
      </iframe>
    </div>

    <!-- Kontak Kami -->
<div class="footer-col">
    <h5>KONTAK KAMI</h5>

    @if(isset($kontakTipe['lokasi']))
        <div class="contact-item">
            <i class="fa-solid fa-map-marker-alt"></i>
            <a href="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d63392.35960927185!2d107.5198394!3d-6.8856789!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e57deea2cc07%3A0x9c3e1e99e541b00f!2sDPMPTSP%20Kota%20Cimahi!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                target="_blank" rel="noopener noreferrer" style="color:white; text-decoration:underline;">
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
