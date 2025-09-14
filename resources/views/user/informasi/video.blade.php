@extends('layouts.navbar')

@section('title', 'Galeri Video')

<h1 class="galeri-title">Galeri Video</h1>

<div class="container">
    <div id="galleries">
        @forelse($video as $item)
            @php
                // Ambil YouTube ID
                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $item->link_youtube, $matches);
                $youtubeId = $matches[1] ?? null;

                $thumb = $youtubeId ? "https://i.ytimg.com/vi/{$youtubeId}/mqdefault.jpg" : asset('images/default-thumb.jpg');
                $videoImage = $youtubeId ? "https://i.ytimg.com/vi/{$youtubeId}/sddefault.jpg" : '';
            @endphp

            @if($youtubeId)
                <div 
                    class="video-item"
                    data-type="youtube"
                    data-title="{{ $item->judul }}"
                    data-description="{{ $item->deskripsi }}"
                    data-thumb="{{ $thumb }}"
                    data-image="{{ $videoImage }}"
                    data-videoid="{{ $youtubeId }}">
                </div>
            @endif
        @empty
            <p class="text-center mt-4">Tidak ada video untuk bulan ini.</p>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $video->links('pagination::bootstrap-5') }}
    </div>
</div>

<!-- JS Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

<!-- Unite Gallery CSS & JS -->
<link rel="stylesheet" href="https://dpmptsp.cimahikota.go.id/dpmptsp/plugins/unitegallery-master/css/unite-gallery.css">
<link rel="stylesheet" href="https://dpmptsp.cimahikota.go.id/dpmptsp/plugins/unitegallery-master/themes/tiles/ug-theme-tiles.css">
<script src="https://dpmptsp.cimahikota.go.id/dpmptsp/plugins/unitegallery-master/js/unitegallery.min.js"></script>
<script src="https://dpmptsp.cimahikota.go.id/dpmptsp/plugins/unitegallery-master/themes/tiles/ug-theme-tiles.js"></script>

<script>
$(document).ready(function() {
    $("#galleries").unitegallery({
        theme_skin: "tiles",
        tiles_type: "justified",
        tile_enable_textpanel: true,
        tile_textpanel_position: "bottom",
        tile_textpanel_always_on: true,
        lightbox_show_fullscreen_button: true,
        lightbox_show_zoom_button: true,
        tile_border_radius: 15,
        tile_spacing_horizontal: 20,
        tile_spacing_vertical: 20,
        tiles_justified_space_between: 15,
        tile_enable_shadow: true,
        tile_shadow_h: 0,
        tile_shadow_v: 4,
        tile_shadow_blur: 8,
        tile_shadow_spread: 0,
        tile_shadow_color: "rgba(0,0,0,0.1)"
    });
});
</script>

<style>
/* --- tetap pakai style Unite Gallery yang atas --- */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f8f9fa;
    line-height: 1.6;
}

.galeri-title {
    text-align: center;
    margin-top: 170px;
    margin-bottom: 40px;
    font-size: 36px;
    font-weight: 700;
    color: #2c3e50;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Custom styling untuk Unite Gallery tiles */
#galleries .ug-tile {
    border-radius: 15px !important;
    overflow: hidden !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    transition: all 0.3s ease !important;
    margin: 10px !important;
}

#galleries .ug-tile:hover {
    transform: translateY(-5px) !important;
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

#galleries .ug-tile img {
    border-radius: 15px !important;
    transition: transform 0.3s ease !important;
}

#galleries .ug-tile:hover img {
    transform: scale(1.05) !important;
}

#galleries .ug-tile .ug-tile-textpanel {
    background: linear-gradient(to top, rgba(0,0,0,0.8), rgba(0,0,0,0.4), transparent) !important;
    border-radius: 0 0 15px 15px !important;
    padding: 15px !important;
}

#galleries .ug-tile .ug-tile-textpanel .ug-tile-title {
    color: #ffffff !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    margin-bottom: 5px !important;
}

#galleries .ug-tile .ug-tile-textpanel .ug-tile-description {
    color: #e0e0e0 !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .galeri-title { font-size: 28px; margin-top: 120px; }
    .container { padding: 0 15px; }
    #galleries .ug-tile { margin: 8px !important; }
}

@media (max-width: 480px) {
    .galeri-title { font-size: 24px; margin-top: 100px; }
    #galleries .ug-tile { margin: 5px !important; }
}

/* Loading state */
#galleries:empty::before {
    content: "Loading videos...";
    display: block;
    text-align: center;
    padding: 50px;
    color: #666;
    font-style: italic;
}

/* --- Pagination style minimal supaya tidak mengganggu --- */
.pagination {
    margin: 0;
}

.pagination .page-link {
    border-radius: 50% !important;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 3px;
}
</style>
