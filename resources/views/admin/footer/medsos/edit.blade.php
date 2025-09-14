@extends('layouts.admin')

@section('title', 'Edit Media Sosial - Admin DPMPTSP Cimahi')

@section('content')
<h2 class="mb-4">Edit Media Sosial</h2>
<div class="card p-3">
    <form action="{{ route('admin.medsos.update', $medsos->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tipe Media</label>
            <select name="tipe" class="form-select" required>
                @php
                    $options = ['Facebook', 'Instagram', 'Twitter', 'YouTube', 'LinkedIn'];
                @endphp
                @foreach ($options as $option)
                    <option value="{{ $option }}" {{ old('tipe', $medsos->tipe) == $option ? 'selected' : '' }}>
                        {{ $option }}
                    </option>
                @endforeach
            </select>
            @error('tipe') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Link</label>
            <input type="url" name="link" class="form-control" value="{{ old('link', $medsos->link) }}" required>
            @error('link') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.medsos.index') }}" class="btn btn-secondary">Kembali</a>
           <button type="submit" class="btn btn-warning btn-edit">Update</button>
        </div>
    </form>
    @include('layouts.konfirmasi.edit')

</div>
@endsection
