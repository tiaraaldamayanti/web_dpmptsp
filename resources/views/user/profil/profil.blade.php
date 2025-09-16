<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Dinas</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil/profil.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>

    <!-- Navbar -->
    @include('layouts.navbar')

    <div class="profil-dinas-section">
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">PROFIL DINAS</h2>
            <span class="garis"></span>
        </div>

        @forelse($profil as $item)
            <div class="profil-content">
                <div class="profil-image">
                    @if($item->gambar)
                        <img src="{{ asset('uploads/' . $item->gambar) }}" 
                             alt="{{ $item->judul }}"
                             onerror="this.src='https://via.placeholder.com/300x200/cccccc/ffffff?text=Profil+Image'">
                    @else
                        <img src="https://via.placeholder.com/300x200/cccccc/ffffff?text=Profil+Image" alt="Default Image">
                    @endif
                </div>

                <div class="profil-text-box">

                    {{-- deskripsi justify --}}
                    <p style="text-align: justify;">
                        {!! $item->deskripsi !!}
                    </p>

                    {{-- kalau ada file tambahan --}}
                    @if($item->file)
                        <div class="link-container mt-2">
                            <p style="text-align: justify; margin-bottom: 6px;">
                                Untuk lebih memperjelas profil DPMPTSP Kota Cimahi berikut kompetensi pegawai 
                                yang bekerja pada DPMPTSP Kota Cimahi:
                            </p>
                            <a href="{{ asset('uploads/' . $item->file) }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="center-link">
                                klik disini
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada data profil.</p>
        @endforelse
    </div>

    <!-- Footer -->
    @include('layouts.footer')

</body>
</html>
