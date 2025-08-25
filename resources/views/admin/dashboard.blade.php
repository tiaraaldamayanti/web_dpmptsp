@extends('layouts.admin')

@section('title', 'Beranda - Admin DPMPTSP Cimahi')

@section('content')
  <h3 class="section-title mb-0">Beranda</h3>

  <div class="flex-grow-1 p-2">
    <div class="row my-4">
      <div class="col-md-3">
        <div class="card-counter">
          <div class="icon-box"><i class="fas fa-file-alt"></i></div>
          <div class="content-box"><h4>2</h4><p>Permohonan Baru</p></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-counter">
          <div class="icon-box"><i class="fas fa-sync-alt"></i></div>
          <div class="content-box"><h4>184</h4><p>Permohonan Proses</p></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-counter">
          <div class="icon-box"><i class="fas fa-check-circle"></i></div>
          <div class="content-box"><h4>1630</h4><p>Permohonan Selesai</p></div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-counter">
          <div class="icon-box"><i class="fas fa-times-circle"></i></div>
          <div class="content-box"><h4>185</h4><p>Permohonan Ditolak</p></div>
        </div>
      </div>
    </div>
  </div>
@endsection
