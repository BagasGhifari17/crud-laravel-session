<!-- resources/views/login.blade.php -->
@extends('layouts.app')

@section('title','Login — Sistem CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card card-pleasant p-4 animate__animated animate__fadeInDown">
            <div class="text-center mb-3">
                <div class="mb-2">
                    <img src="https://images.unsplash.com/photo-1525182008055-f88b95ff7980?q=80&w=400&auto=format&fit=crop&crop=faces" alt="hero" class="img-fluid rounded float-slow" style="height:90px;width:90px;object-fit:cover;">
                </div>
                <h4 class="fw-bold" style="color:var(--accent1)">Selamat Datang</h4>
                <p class="text-muted small">Masuk sebagai admin untuk mengelola data.</p>
            </div>

            @if(session('error'))
                <div class="alert alert-danger small">{{ session('error') }}</div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-accent btn-lg">Masuk</button>
                    <a class="btn btn-outline-secondary" href="#" onclick="alert('Gunakan username: admin, password: 123'); return false;">Cara Login</a>
                </div>
            </form>

            <p class="mt-3 text-center text-muted small">© {{ date('Y') }} Sistem CRUD</p>
        </div>
    </div>
</div>
@endsection
