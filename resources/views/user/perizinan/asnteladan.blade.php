<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASN Teladan DPMPTSP</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perizinan/asnteladan.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    
</head>
<body>
    <!-- Navbar -->
    @include('layouts.navbar')

    <div class="judul-wrapper">
        <span class="garis"></span>
        <h2 class="judul">
            ASN TELADAN DPMPTSP
        </h2>
        <span class="garis"></span>
    </div>

    <div class="container">
        <div id="asnDataContainer" data-asn='@json($asnByYear)'></div>
        <!-- Input Tahun -->
        <input type="number" id="currentYear" class="year-input" value="{{ $year ?? now()->year }}">
        
        <div class="slider-container">
            <div class="slides" id="slides"></div>
            <button class="nav-button prev" onclick="prevSlide()">‹</button>
            <button class="nav-button next" onclick="nextSlide()">›</button>
        </div>
    </div>

    <!-- Modal -->
    <div id="photoModal" class="modal">
        <span class="close">&times;</span>
        <img class="modal-content" id="modalImage">
        <div id="caption"></div>
    </div>
    

    <!-- Footer -->
    @include('layouts.footer')
    
<script>
    // Data dari Laravel
    const asnData = JSON.parse(document.getElementById('asnDataContainer').dataset.asn);


    // Ambil daftar tahun
    const years = Object.keys(asnData).map(Number).sort((a,b)=>a-b);
    let currentSlideIndex = years.indexOf(Number(document.getElementById('currentYear').value)) || 0;

    function createSlide(year) {
        const photos = asnData[year] || [];
        return `
            <div class="slide" data-year="${year}">
                ${photos.map(item => `
                    <div class="photo">
                        <img src="/uploads/${item.file}" alt="ASN Teladan ${year}">
                    </div>
                `).join('')}
            </div>
        `;
    }

    function generateSlides() {
        const slidesContainer = document.getElementById('slides');
        slidesContainer.innerHTML = years.map(year => createSlide(year)).join('');
    }

    function updateSlider() {
        const slidesContainer = document.getElementById('slides');
        const yearInput = document.getElementById('currentYear');
        slidesContainer.style.transform = `translateX(-${currentSlideIndex * 100}%)`;
        yearInput.value = years[currentSlideIndex];
    }

    function nextSlide() {
        currentSlideIndex = (currentSlideIndex + 1) % years.length;
        updateSlider();
    }

    function prevSlide() {
        currentSlideIndex = (currentSlideIndex - 1 + years.length) % years.length;
        updateSlider();
    }

    // ✅ Custom Alert
    function showCustomAlert(message) {
        const alertBox = document.createElement("div");
        alertBox.className = "custom-alert";
        alertBox.innerHTML = `
            <div class="alert-content">
                <p>${message}</p>
                <button id="alertClose">OK</button>
            </div>
        `;
        document.body.appendChild(alertBox);

        document.getElementById("alertClose").onclick = () => {
            alertBox.remove();
        };
    }

    // Event: input tahun manual
    document.getElementById('currentYear').addEventListener('change', function() {
        const inputYear = parseInt(this.value);
        const yearIndex = years.indexOf(inputYear);
        if (yearIndex !== -1) {
            currentSlideIndex = yearIndex;
            updateSlider();
        } else {
            showCustomAlert("Tahun yang kamu pilih belum tersedia!");
            this.value = years[currentSlideIndex];
        }
    });

    // Keyboard nav
    document.addEventListener('keydown', function(e) {
        if (e.key === 'ArrowLeft') prevSlide();
        if (e.key === 'ArrowRight') nextSlide();
    });

    // Init
    generateSlides();
    updateSlider();

    // Modal foto
    const modal = document.getElementById("photoModal");
    const modalImg = document.getElementById("modalImage");
    const captionText = document.getElementById("caption");
    const span = document.getElementsByClassName("close")[0];

    document.addEventListener("click", function(e) {
        if (e.target.tagName === "IMG" && e.target.closest(".photo")) {
            modal.style.display = "block";
            modalImg.src = e.target.src;
            captionText.innerHTML = e.target.alt;
        }
    });
    span.onclick = function() {
        modal.style.display = "none";
    };
    modal.onclick = function(e) {
        if (e.target === modal) {
            modal.style.display = "none";
        }
    };
</script>

</body>
</html>
