<!-- resources/views/crud/index.blade.php -->
@extends('layouts.app')

@section('title','Data Keahlian — Sistem CRUD')

@push('styles')
<style>
    .dt-toolbar { display:flex; gap:10px; justify-content:space-between; align-items:center; margin-bottom:12px; }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="mb-0">Data Keahlian</h3>
        <small class="text-muted">Kelola data keahlian (disimpan di session)</small>
    </div>
    <div>
        <a href="{{ route('crud.create') }}" class="btn btn-accent">+ Tambah Data</a>
    </div>
</div>

<div class="card card-pleasant p-3 animate__animated animate__fadeInUp">
    <div class="dt-toolbar">
        <div>
            <strong>Daftar</strong>
        </div>
        <div>
            <input id="tableSearch" class="form-control form-control-sm" placeholder="Cari nama atau keahlian..." style="min-width:220px;">
        </div>
    </div>

    <div class="table-responsive">
        <table id="tableMain" class="table table-hover table-bordered align-middle" style="width:100%;">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Keahlian</th>
                    <th>Foto</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($data as $item)
                <tr>
                    <td>{{ $item['id'] }}</td>
                    <td>{{ $item['nama'] }}</td>
                    <td>{{ $item['keahlian'] }}</td>
                    <td class="text-center">
                        @if($item['foto'])
                            <img src="{{ asset('uploads/'.$item['foto']) }}" alt="foto" class="avatar-sm">
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('crud.edit', $item['id']) }}" class="btn btn-warning btn-sm me-1">Edit</a>
                        <a href="{{ route('crud.delete', $item['id']) }}" class="btn btn-danger btn-sm btn-delete">Hapus</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data. Tambah data baru terlebih dahulu.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(){
        // init DataTable
        var table = $('#tableMain').DataTable({
            paging: true,
            info: false,
            lengthChange: false,
            language: { search: "", searchPlaceholder: "Cari..." }
        });

        // custom search input
        $('#tableSearch').on('keyup', function(){
            table.search(this.value).draw();
        });

        // small animation on draw
        table.on('draw', function(){
            $('#tableMain tbody tr').addClass('animate__animated animate__fadeInUp');
            setTimeout(function(){
                $('#tableMain tbody tr').removeClass('animate__animated animate__fadeInUp');
            }, 700);
        });
    });
</script>
@endpush
