@extends('layouts.navbar')
@section('title', 'Galeri Foto')

<section class="galeri-section">
    <div class="container">
        <!-- Judul -->
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">GALERI FOTO</h2>
            <span class="garis"></span>
        </div>

        <!-- Filter Bulan (di kanan) -->
        <div class="filter-wrapper" style="text-align:right; margin-bottom:20px;">
            <form method="GET" action="{{ route('galeri.index') }}" class="filter-form">
                <input type="month" name="month" class="filter-month"
                       value="{{ request('month') }}"
                       onchange="this.form.submit()">
            </form>
        </div>

        <!-- Gallery Grid -->
        <div class="justified-gallery">
            @if($galeri->count())
                @foreach($galeri as $index => $item)
                    <div class="justified-item" data-index="{{ $index }}">
                        <img src="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/no-image.png') }}" 
                            alt="{{ $item->judul }}">
                        <div class="caption-container">
                            <div class="caption">{{ $item->judul }}</div>
                            <div class="date">{{ $item->created_at ? $item->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}</div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center text-muted" style="width:100%; margin-top:50px; font-size:18px;">
                    Tidak ada foto untuk bulan ini.
                </p>
            @endif
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $galeri->withQueryString()->links('pagination::bootstrap-5') }}
        </div>

    </div>
</section>

<!-- Modal Popup -->
<div id="imageModal" class="modal">
    <span class="close" onclick="closeModal()">&times;</span>
    <div class="modal-content">
        <button class="nav-btn prev" onclick="changeSlide(-1)">&#10094;</button>
        <img id="modalImg" src="" alt="">
        <button class="nav-btn next" onclick="changeSlide(1)">&#10095;</button>
    </div>
    <div class="modal-caption">
        <h3 id="modalTitle"></h3>
        <p id="modalDate"></p>
    </div>
</div>

<!-- Hidden data for JS -->
<div id="galeri-data" style="display:none;">
    @foreach($galeri as $item)
        <div class="galeri-item-data" 
             data-foto="{{ $item->foto ? asset('storage/' . $item->foto) : asset('img/no-image.png') }}"
             data-judul="{{ $item->judul }}"
             data-tanggal="{{ $item->created_at ? $item->created_at->format('d M Y') : 'Tanggal tidak tersedia' }}">
        </div>
    @endforeach
</div>

<script>
// Modal JS (sama seperti sebelumnya)
let currentSlide = 0;
let galeriData = [];

document.addEventListener('DOMContentLoaded', function() {
    const dataElements = document.querySelectorAll('.galeri-item-data');
    galeriData = Array.from(dataElements).map(el => ({
        foto: el.getAttribute('data-foto'),
        judul: el.getAttribute('data-judul'),
        tanggal: el.getAttribute('data-tanggal')
    }));

    document.querySelectorAll('.justified-item').forEach(item => {
        item.addEventListener('click', function() {
            const index = parseInt(this.dataset.index);
            openModal(index);
        });
    });
});

function openModal(index) {
    currentSlide = index;
    document.getElementById('imageModal').style.display = 'flex';
    updateModalContent();
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('imageModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function changeSlide(direction) {
    currentSlide += direction;
    if(currentSlide >= galeriData.length) currentSlide = 0;
    if(currentSlide < 0) currentSlide = galeriData.length - 1;
    updateModalContent();
}

function updateModalContent() {
    const current = galeriData[currentSlide];
    document.getElementById('modalImg').src = current.foto;
    document.getElementById('modalTitle').textContent = current.judul;
    document.getElementById('modalDate').textContent = current.tanggal;
}

window.onclick = function(event) {
    if(event.target == document.getElementById('imageModal')) closeModal();
}

document.addEventListener('keydown', function(event) {
    const modal = document.getElementById('imageModal');
    if(modal.style.display === 'flex') {
        if(event.key === 'ArrowLeft') changeSlide(-1);
        else if(event.key === 'ArrowRight') changeSlide(1);
        else if(event.key === 'Escape') closeModal();
    }
});
</script>

<style>
/* Judul & gallery */
.judul-wrapper { text-align:center; margin:80px 0 40px 0; margin-top: 170px; }
.judul { font-family: 'Roboto', sans-serif; font-size:36px; font-weight:700; color:#2c3e50; }
.justified-gallery { display:flex; flex-wrap:wrap; gap:15px; }
.justified-item { flex:1 1 calc(33.333% - 10px); min-width:200px; cursor:pointer; position:relative; overflow:hidden; border-radius:10px; }
.justified-item img { width:100%; height:200px; object-fit:cover; transition:0.3s; }
.justified-item:hover img { transform:scale(1.05); }

.caption-container { position:absolute; bottom:10px; width:100%; text-align:center; }
.caption { font-size:14px; font-weight:600; color:#fff; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; text-overflow:ellipsis; line-height:1.2; max-height:2.4em; }
.date { font-size:12px; color:#ffd700; margin-top:3px; }
.filter-wrapper {
    text-align: right;
}
/* Modal */
.modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.9); align-items:center; justify-content:center; flex-direction:column; z-index:9999; }
.modal-content { position:relative; max-width:90%; max-height:80%; display:flex; align-items:center; justify-content:center; }
.modal-content img { max-width:100%; max-height:80vh; object-fit:contain; border-radius:10px; }

.close { position:absolute; top:20px; right:35px; font-size:40px; color:#fff; cursor:pointer; z-index:10000; }
.nav-btn {
    position: absolute; 
    top: 50%; 
    transform: translateY(-50%);
    background-color: rgba(255,255,255,0.2); 
    color: white; 
    border: none;
    font-size: 24px; 
    width: 50px;   /* buat lingkaran */
    height: 50px;  /* buat lingkaran */
    line-height: 50px; /* center icon vertikal */
    text-align: center;
    cursor: pointer; 
    border-radius: 50%; /* lingkaran */
    transition: background-color 0.3s ease; 
    z-index: 10000;
}

.nav-btn:hover { 
    background-color: rgba(255,255,255,0.4); 
}
.prev { left: -60px; }
.next { right: -60px; }

/* Pagination wrapper */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 30px;
}

.pagination {
    display: flex;
    flex-wrap: nowrap; /* pastikan tidak turun ke bawah */
    list-style: none;
    padding: 0;
    gap: 6px; /* jarak antar angka */
}

.pagination .page-item {
    display: inline-block; /* biar tetap sejajar */
}

.pagination .page-link {
    display: flex;
    align-items: center;
    justify-content: center;
    min-width: 38px;
    height: 38px;
    border: none;
    border-radius: 8px;
    background: #f0f0f0;
    color: #333;
    font-weight: 500;
    transition: all 0.3s ease;
}



.pagination .page-link:hover {
    background: #007bff;
    color: #fff;
}

.pagination .active .page-link {
    background: #007bff;
    color: #fff;
    font-weight: bold;
    box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}

.pagination .disabled .page-link {
    background: #e0e0e0;
    color: #aaa;
    pointer-events: none;
}

/* Responsive */
@media (max-width: 768px) {
    .judul-wrapper { margin-top: 100px; }
    .judul { font-size: 18px; }
    .berita-section .container { width: 95%; padding: 20px; }
}
@media(max-width:768px){
    .prev{left:-45px;} 
    .next{right:-45px;}
}
@media(max-width:480px){
    .prev{left:10px;} 
    .next{right:10px;}
}

</style>
