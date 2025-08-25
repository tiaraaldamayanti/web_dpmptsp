<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASN Teladan DPMPTSP</title>
    <link rel="stylesheet" href="{{ asset('css/perizinan/asnteladan.css') }}">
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
        <!-- Input Tahun -->
        <input type="number" id="currentYear" class="year-input" value="{{ $year ?? 2023 }}">
        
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

<script>
    // Data tahun
    const years = [2020, 2021, 2022, 2023, 2024, 2025];
    let currentSlideIndex = 3; // default ke index 2023
    const initialYear = Number(document.getElementById('currentYear').value) || 2023;
    const foundIndex = years.indexOf(initialYear);
    if (foundIndex !== -1) currentSlideIndex = foundIndex;

    function createSlide(year) {
        const photoMap = {
            2020: ["img/asn.png", "img/asn.png"],
            2021: ["img/asn_teladan.jpg", "img/asn.png"],
            2022: ["img/asn_teladan.jpg", "img/asn.png"],
            2023: ["img/asn_teladan.jpg", "img/asn.png"],
            2024: ["img/asn.png", "img/asn.png"],
            2025: ["img/asn_teladan.jpg", "img/asn.png"]
        };
        const photos = photoMap[year] || ["img/asn.jpg", "img/asn.png"];
        return `
            <div class="slide" data-year="${year}">
                <div class="photo"><img src="${photos[0]}" alt="Foto ${year} - 1"></div>
                <div class="photo"><img src="${photos[1]}" alt="Foto ${year} - 2"></div>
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
