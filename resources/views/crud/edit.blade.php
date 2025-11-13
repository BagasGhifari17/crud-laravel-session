<!-- resources/views/crud/edit.blade.php -->
@extends('layouts.app')

@section('title','Edit Data — Sistem CRUD')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card card-pleasant p-4 animate__animated animate__fadeInUp">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Edit Data</h5>
                <a href="{{ route('crud.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
            </div>

            <form action="{{ route('crud.update', $item['id']) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" value="{{ $item['nama'] }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keahlian</label>
                    <input type="text" name="keahlian" class="form-control" value="{{ $item['keahlian'] }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control">
                    @if($item['foto'])
                        <div class="mt-2">
                            <img src="{{ asset('uploads/'.$item['foto']) }}" class="avatar-sm" alt="foto">
                        </div>
                    @endif
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto.</small>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-accent">Update</button>
                    <a href="{{ route('crud.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
