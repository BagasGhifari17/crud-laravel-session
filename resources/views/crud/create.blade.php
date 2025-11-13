<!-- resources/views/crud/create.blade.php -->
@extends('layouts.app')

@section('title','Tambah Data — Sistem CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-pleasant p-4 animate__animated animate__fadeInUp">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Tambah Data Baru</h5>
                <a href="{{ route('crud.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>

            <form action="{{ route('crud.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keahlian</label>
                    <input type="text" name="keahlian" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control">
                    <small class="text-muted">JPG/PNG. Jika diupload, gambar akan disimpan di folder <code>/public/uploads</code>.</small>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent">Simpan</button>
                    <a href="{{ route('crud.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
