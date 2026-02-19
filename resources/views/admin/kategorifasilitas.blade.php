@extends('layouts.sidebar')

@section('title', 'Kelola Kategori Fasilitas')
@section('page-title', 'Kelola Kategori Fasilitas')

@section('content')

<div class="card p-4 border border-primary">

{{-- STATISTIK --}}
<div class="row mb-4">
    <div class="col-md-4">
        <div class="border rounded p-3 text-center">
            <small>Total Kategori</small>
            <h3>{{ $total }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="border rounded p-3 text-center">
            <small>Kategori Aktif</small>
            <h3>{{ $aktif }}</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="border rounded p-3 text-center">
            <small>Kategori Nonaktif</small>
            <h3>{{ $nonaktif }}</h3>
        </div>
    </div>
</div>

<hr>

{{-- TAMBAH KATEGORI --}}
<h6>Tambah Kategori Fasilitas</h6>

<form action="/admin/kategori-fasilitas" method="POST" class="mb-4">
@csrf

<div class="row g-2">
    <div class="col-md-3">
        <input class="form-control" name="nama_kategori" placeholder="Nama Kategori" required>
    </div>

    <div class="col-md-4">
        <input class="form-control" name="deskripsi" placeholder="Deskripsi">
    </div>

    <div class="col-md-2">
        <select class="form-select" name="status">
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>

    <div class="col-md-3">
        <button class="btn btn-primary w-100">
            <i class="fa fa-plus"></i> Tambah
        </button>
    </div>
</div>
</form>

<hr>

{{-- DAFTAR KATEGORI --}}
<h6>Daftar Kategori Fasilitas</h6>

<table class="table table-bordered table-sm">
    <thead class="table-light">
        <tr>
            <th width="40">No</th>
            <th>Nama Kategori</th>
            <th>Deskripsi</th>
            <th width="100">Status</th>
            <th width="180">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori as $k)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $k->nama_kategori }}</td>
            <td>{{ $k->deskripsi }}</td>
            <td>
                <span class="badge {{ $k->status ? 'bg-success' : 'bg-danger' }}">
                    {{ $k->status ? 'Aktif' : 'Nonaktif' }}
                </span>
            </td>
            <td>

                {{-- HAPUS --}}
                <form action="/admin/kategori-fasilitas/{{ $k->id }}" method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Yakin hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="center btn btn-danger btn-sm">
                        <i class="fa fa-trash"></i> Hapus
                    </button>
                </form>

            </td>
        </tr>
        @endforeach
    </tbody>
</table>

</div>
@endsection
