@extends('layouts.admin')

@section('title', 'Edit Agenda - Admin DPMPTSP Cimahi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <a href="{{ route('admin.agenda.index') }}" class="text-decoration-none mb-3 d-inline-block fs-5">
    ← Kembali | Edit Agenda
  </a>
</div>

<div class="d-flex justify-content-center">
  <div class="card p-4" style="width: 600px; max-width: 100%;">
    <form action="{{ route('admin.agenda.update', $agenda->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul Agenda</label>
        <input type="text" name="judul" class="form-control" value="{{ $agenda->judul }}" required>
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Agenda</label>
        <textarea name="isi" class="form-control" rows="4" required>{{ $agenda->isi }}</textarea>
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ $agenda->tanggal }}" required>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.agenda.index') }}" class="btn btn-secondary">Batal</a>
      </div>
    </form>
  </div>
</div>
@endsection
