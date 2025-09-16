<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GALERI VIDEO</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}"> 
    <link rel="stylesheet" href="{{ asset('css/informasi/video.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
</head>
<body>
@include('layouts.navbar')

<section class="video-section">
    <div class="container">
        <!-- Judul -->
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">GALERI VIDEO</h2>
            <span class="garis"></span>
        </div>

        <!-- Daftar Video -->
        <div id="galleries">
            @forelse($video as $item)
                @php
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
                <p style="font-size:1.1rem; color:#555; text-align:center;">Tidak ada video untuk bulan ini.</p>
            @endforelse
        </div>

        <!-- Paginasi -->
        <div class="pagination-wrapper">
            {{ $video->links('vendor.pagination.bootstrap-5') }}
        </div>
    </div>
</section>

@include('layouts.footer')

<!-- JS Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>

<!-- Unite Gallery -->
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

</body>
</html>