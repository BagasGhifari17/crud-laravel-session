<!-- resources/views/dashboard.blade.php -->
@extends('layouts.app')

@section('title','Dashboard — Sistem CRUD')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card card-pleasant p-4 animate__animated animate__fadeInUp">
            <div class="d-flex align-items-center gap-3">
                <img src="https://avatars.dicebear.com/api/identicon/{{ session('user') ?? 'admin' }}.svg" alt="avatar" class="avatar-sm">
                <div>
                    <h4 class="mb-0">Halo, {{ session('user') ?? 'Admin' }} 👋</h4>
                    <small class="text-muted">Selamat datang di panel administrasi sederhana.</small>
                </div>
            </div>

            <div class="row mt-4 g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, rgba(123,92,255,0.06), rgba(255,209,102,0.03));">
                        <h6 class="mb-1">Total Data</h6>
                        <?php $count = count(session('data', [])); ?>
                        <h3 class="mb-0">{{ $count }}</h3>
                        <small class="text-muted">Data tersimpan di session</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background: linear-gradient(90deg, rgba(255,107,107,0.06), rgba(123,92,255,0.03));">
                        <h6 class="mb-1">Aksi Cepat</h6>
                        <div class="mt-2">
                            <a href="{{ route('crud.create') }}" class="btn btn-accent btn-sm">+ Tambah Data</a>
                            <a href="{{ route('crud.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Data</a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-pleasant p-3 animate__animated animate__fadeInRight">
            <h6 class="mb-2">Tips & Info</h6>
            <p class="small text-muted">Data disimpan sementara di session. Restart server atau clear session akan menghapus data. Gunakan fitur export jika ingin menyimpan permanen.</p>

            <div class="mt-3">
                <a href="{{ route('crud.index') }}" class="btn btn-accent btn-sm w-100">Kelola Data Sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
