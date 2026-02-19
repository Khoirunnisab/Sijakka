@extends('layouts.sidebar')

@section('title', 'Detail & Update Aduan')
@section('page-title', 'Detail & Update Aduan')

@section('content')

<div class="card p-4 border border-primary">

{{-- STATUS --}}
<span class="badge 
{{ $aduan->status=='selesai'?'bg-success':($aduan->status=='diproses'?'bg-primary':'bg-warning text-dark') }}">
{{ strtoupper($aduan->status) }}
</span>

<hr>

{{-- INFORMASI --}}
<h6>Informasi Aduan</h6>
<table class="table table-sm">
<tr><td>No. Aduan</td><td>{{ $aduan->kode_aduan }}</td></tr>
<tr><td>Tanggal</td><td>{{ $aduan->tanggal }}</td></tr>
<tr><td>Pelapor</td><td>{{ $aduan->nama }}</td></tr>
<tr><td>Kategori</td><td>{{ $aduan->kategori }}</td></tr>
<tr><td>Lokasi</td><td>{{ $aduan->lokasi }}</td></tr>
</table>

<p><strong>Deskripsi:</strong><br>{{ $aduan->deskripsi }}</p>

@if($aduan->foto)
    <img src="{{ asset('storage/'.$aduan->foto) }}" class="img-fluid mb-3" width="300">
@endif

<hr>

{{-- UPDATE STATUS --}}
<form action="{{ route('admin.dataaduan.update', $aduan->id) }}" method="POST">
    @csrf
    @method('PUT')

    <h6>Update Status</h6>

    <select name="status" class="form-select mb-2" required>
        <option value="diproses" {{ $aduan->status=='diproses'?'selected':'' }}>Diproses</option>
        <option value="selesai" {{ $aduan->status=='selesai'?'selected':'' }}>Selesai</option>
        <option value="ditolak" {{ $aduan->status=='ditolak'?'selected':'' }}>Ditolak</option>
    </select>

    <input type="date" name="tanggal_keterangan"
           class="form-control mb-2"
           value="{{ date('Y-m-d') }}" required>

    <textarea name="keterangan" class="form-control mb-3"
        placeholder="Keterangan update..." required></textarea>

    <button class="btn btn-primary w-100">
        <i class="fa fa-sync"></i> Update Status
    </button>
</form>

<hr>

{{-- RIWAYAT --}}
<h6>Riwayat Proses</h6>

@foreach($aduan->riwayats as $r)
<div class="border rounded p-2 mb-2">
    <small class="text-muted">
        {{ $r->created_at->format('d M Y H:i') }}
    </small><br>
    <strong>{{ strtoupper($r->status) }}</strong><br>
    {{ $r->keterangan }}
</div>

@endforeach

</div>
@endsection
