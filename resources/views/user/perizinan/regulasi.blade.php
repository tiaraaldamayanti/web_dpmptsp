<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peraturan Perizinan Yang Berlaku</title>
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/perizinan/regulasi.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
</head>
<body>
<!-- Navbar -->
 @include('layouts.navbar')

<div class="judul-wrapper">
    <span class="garis"></span>
    <h2 class="judul">
        PERATURAN PERIZINAN YANG BERLAKU
    </h2>
    <span class="garis"></span>
</div>

    <div class="container">
        @include('layouts.search')
        <table>
            <thead>
                <tr>
                    <th>TENTANG</th>
                    <th>DESKRIPSI</th>
                    <th>FILE</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Standar Pelayanan DPMPTSP Cimahi 2023</td>
                    <td>Standar Pelayanan DPMPTSP Cimahi 2023</td>
                    <td><a href="#" class="btn-unduh">Unduh</a></td>
                </tr>
                <tr>
                    <td>Standar Pelayanan DPMPTSP Cimahi 2024</td>
                    <td>Standar Pelayanan DPMPTSP Cimahi 2024</td>
                    <td><a href="#" class="btn-unduh">Unduh</a></td>
                </tr>
            </tbody>
        </table>
    </div>

<!--footer-->
@include('layouts.footer')

<script>
    // Ambil elemen
    const searchInput = document.getElementById('searchInput');
    const rows = document.querySelectorAll('table tbody tr');
    const noResults = document.getElementById('noResults'); // dari layouts.search
    const thead = document.querySelector('table thead');

    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        let hasResults = false;

        rows.forEach(row => {
            const cellsText = row.textContent.toLowerCase();

            if (searchTerm === '' || cellsText.includes(searchTerm)) {
                row.style.display = '';
                hasResults = true;
            } else {
                row.style.display = 'none';
            }
        });

        // kalau ga ada hasil
        if (!hasResults) {
            noResults.style.display = 'block';
            thead.style.display = 'none'; // sembunyikan judul tabel
        } else {
            noResults.style.display = 'none';
            thead.style.display = 'table-header-group'; // balikin judul tabel
        }
    });

    // Clear search pakai Escape
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            this.value = '';
            this.dispatchEvent(new Event('input'));
        }
    });
</script>


</body>
</html>
