<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Jenis Layanan</title>

  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
  <link rel="stylesheet" href="{{ asset('css/perizinan/jenislayanan.css') }}">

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
        <div class="accordion-item">
          <button class="accordion-header">1. Izin Penebangan Pohon</button>
          <div class="accordion-body">
            <ul>
              <li><strong>Penjelasan</strong><br>
                Penebangan Pohon adalah perbuatan menebang atau memotong pohon dengan cara tertentu, dan perbuatan memotong atau memangkas dahan/cabang; termasuk dalam pengertian penebangan pohon adalah kegiatan membakar, melukai, memberikan zat-zat tertentu, yang dapat menyebabkan pohon menjadi rusak atau mati.
              </li>
              <li><strong>Persyaratan</strong>
                <ul>
                  <li>a. Formulir isian permohonan izin penebangan pohon pada lahan Pemerintah Kota Cimahi (bermaterai Rp10.000,-);</li>
                  <li>b. Salinan KTP Pemohon yang masih berlaku;</li>
                  <li>c. Surat kuasa dan salinan KTP yang dikuasakan jika bukan pemohon yang mengurusnya (bermaterai Rp10.000,-);</li>
                </ul>
              </li>
            </ul>
          </div>
        </div>

        <div class="accordion-item">
          <button class="accordion-header">2. Izin Usaha Mikro</button>
          <div class="accordion-body">
            <ul>
              <li><strong>Penjelasan</strong><br>
                Izin usaha mikro diberikan kepada pelaku usaha kecil yang memenuhi persyaratan tertentu.
              </li>
              <li><strong>Persyaratan</strong>
                <ul>
                  <li>a. Formulir permohonan yang telah diisi lengkap</li>
                  <li>b. Fotokopi KTP</li>
                  <li>c. Surat keterangan domisili usaha</li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    

<!--footer-->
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
