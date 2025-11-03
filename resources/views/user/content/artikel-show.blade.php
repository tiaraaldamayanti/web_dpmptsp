<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artikel->judul }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
    .artikel-show-container {
        max-width: 1100px;
        margin: 200px auto 50px auto; 
        padding: 0 20px;
        text-align: center;
    }

    .artikel-show-container h1 {
        font-size: 2rem;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .artikel-show-container p {
        color: #666;
        font-size: 0.95rem;
        margin-bottom: 20px;
    }

    .artikel-show-container img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .artikel-show-container .content {
        text-align: justify; 
        line-height: 1.8;
        margin-bottom: 30px;
    }

    .artikel-show-container .btn-back {
        display: inline-block;
        padding: 10px 20px;
        background: #0d6efd;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .artikel-show-container .btn-back:hover {
        background: #0b5ed7;
    }

    @media (max-width: 768px) {
        .artikel-show-container {
            margin: 100px 20px 50px 20px; 
        }

        .artikel-show-container h1 {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .artikel-show-container p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
    }

    @media (max-width: 430px) {
        .artikel-show-container {
            margin: 100px auto 50px auto; 
        }

        .artikel-show-container h1 {
            font-size: 1.2rem;
        }
    }
    </style>
</head>
<body>
    @include('layouts.navbar')

    <div class="artikel-show-container">
        <h1>{{ $artikel->judul }}</h1>
        <p>{{ \Carbon\Carbon::parse($artikel->created_at)->translatedFormat('d F Y') }}</p>

        @if($artikel->gambar)
            <img src="{{ asset('storage/'.$artikel->gambar) }}" alt="{{ $artikel->judul }}">
        @endif

        <div class="content">
            {!! $artikel->isi !!}
        </div>

        <a href="{{ url('/') }}" class="btn-back">← Kembali</a>
    </div>
</body>
</html>
