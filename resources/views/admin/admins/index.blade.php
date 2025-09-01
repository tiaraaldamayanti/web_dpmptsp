@extends('layouts.admin')

@section('title', 'Kelola Admin')

@section('content')
<div class="container">
    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary mb-3">Tambah Admin</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
        @foreach($admins as $admin)
        <tr>
            <td>{{ $admin->name }}</td>
            <td>{{ $admin->email }}</td>
            <td>
                @if($admin->photo)
                    <img src="{{ asset('storage/' . $admin->photo) }}" width="50">
                @else
                    <img src="https://i.ibb.co/Krn6vLc/user.png" width="50">
                @endif
            </td>
            <td>
                <a href="{{ route('admin.admins.edit', $admin) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('admin.admins.destroy', $admin) }}" method="POST" style="display:inline-block;">
                    @csrf @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
