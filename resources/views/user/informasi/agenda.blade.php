<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGENDA</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/informasi/agenda.css') }}">
</head>
<body>
@include('layouts.navbar')

<section class="agenda-section">
    <div class="container">
        <!-- Judul -->
        <div class="judul-wrapper">
            <span class="garis"></span>
            <h2 class="judul">AGENDA</h2>
            <span class="garis"></span>
        </div>

        <!-- Filter Bulan -->
        <div class="filter-wrapper">
            <form method="GET" action="{{ route('agenda.index') }}" class="filter-form">
                <input type="month" name="month" class="filter-month"
                       value="{{ request('month') }}"
                       onchange="this.form.submit()">
            </form>
        </div>

        <!-- List Agenda -->
        <div class="row">
            @if($agenda->count())
                @foreach($agenda as $item)
                    <div class="col">
                        <div class="card agenda-card">
                            <div class="card-body">
                                <h5 class="agenda-judul text-center">
                                    <i class="fas fa-clipboard-list"></i> {{ $item->judul }}
                                </h5>
                                <p class="agenda-tanggal text-center">
                                    <i class="fa-regular fa-calendar"></i>
                                    {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                                </p>
                                <p class="agenda-desc">
                                    {{ Str::limit(strip_tags($item->isi), 120, '...') }}
                                </p>
                                <button class="btn btn-primary" onclick="openModal({{ $item->id }})">
                                    Baca Selengkapnya
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal -->
                    <div id="agendaModal{{ $item->id }}" class="modal">
                        <div class="modal-content">
                            <span class="close" onclick="closeModal({{ $item->id }})">&times;</span>
                            <h3 class="text-center"><i class="fas fa-clipboard-list"></i> {{ $item->judul }}</h3>
                            <p class="agenda-tanggal text-center">
                                <i class="fa-regular fa-calendar"></i>
                                {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                            </p>
                            <div class="agenda-body">
                                {!! $item->isi !!}
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="pagination-wrapper">
                    {{ $agenda->links('vendor.pagination.bootstrap-5') }}
                </div>
            @else
                <p class="text-center text-muted">Belum ada agenda.</p>
            @endif
        </div>
    </div>
</section>

@include('layouts.footer')

<script>
    function openModal(id) {
        document.getElementById('agendaModal' + id).style.display = 'block';
    }

    function closeModal(id) {
        document.getElementById('agendaModal' + id).style.display = 'none';
    }

    window.addEventListener('click', function(e) {
        const modals = document.querySelectorAll('.modal');
        modals.forEach(modal => {
            if(e.target === modal) modal.style.display = 'none';
        });
    });
</script>
</body>
</html>
