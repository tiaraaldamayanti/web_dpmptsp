<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>@yield('title', 'DPMPTSP')</title>

  <!-- Styles -->
  <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

  <!-- Font Awesome CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

  @include('partials.navbar')<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Index</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    {{-- Navbar --}}
    <header class="navbar">
        @include('partials.navbar')
    </header>

    {{-- Hero Section --}}
    <section class="hero">
        <div class="arrow-button left" onclick="prevImage()">&#10094;</div>
        <div class="arrow-button right" onclick="nextImage()">&#10095;</div>

        <img id="hero-image" src="{{ asset('img/1.png') }}" alt="Foto Utama" class="hero-image">
    </section>

    {{-- Script --}}
    <script>
        const images = [
            "{{ asset('img/1.png') }}",
            "{{ asset('img/2.png') }}",
            "{{ asset('img/3.png') }}"
        ];

        let index = 0;
        const imageElement = document.getElementById('hero-image');

        function showImage(newIndex) {
            imageElement.classList.remove('fade-in');
            void imageElement.offsetWidth; // trigger reflow
            index = (newIndex + images.length) % images.length;
            imageElement.src = images[index];
            imageElement.classList.add('fade-in');
        }

        function nextImage() {
            showImage(index + 1);
        }

        function prevImage() {
            showImage(index - 1);
        }

        setInterval(() => {
            nextImage();
        }, 4000);
    </script>
</body>
</html>


  <main>
    @yield('content')
  </main>

</body>
</html>
