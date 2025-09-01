@extends('layouts.admin-login')

@section('title', 'Login Admin')

@section('content')
<style>
    body {
        background: url("{{ asset('img/login.jpg') }}") no-repeat center center fixed;
        background-size: cover;
    }
    .overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.4); /* abu-abu transparan */
    }
    .login-wrapper {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        height: 100vh;
    }
</style>

<div class="overlay"></div>

<div class="login-wrapper">
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <h3 class="mb-3 text-center">Login Admin</h3>

        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Login</button>
        </form>
    </div>
</div>
@endsection
