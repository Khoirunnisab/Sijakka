@extends('layouts.sidebar')

@section('title', 'Data Aduan')
@section('page-title', 'Data Aduan')

@section('content')

{{-- HEADER --}}
<div class="card mb-3 p-3">
    <h5 class="mb-0">Data Aduan</h5>
    <small class="text-muted">Kelola aduan masyarakat</small>
</div>

{{-- FILTER --}}
<form method="GET" class="card mb-3 p-3">
    <div class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="semua">Semua</option>
                <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Proses</option>
                <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Kategori</label>
            <select name="kategori" class="form-select">
                <option value="semua">Semua</option>
                @foreach($kategoriList as $kategori)
                    <option value="{{ $kategori }}" {{ request('kategori')==$kategori?'selected':'' }}>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Cari</label>
            <input type="text" name="cari"
                   value="{{ request('cari') }}"
                   class="form-control"
                   placeholder="Cari...">
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </div>
</form>

{{-- LIST ADUAN --}}
<div class="card p-3 mb-3">
    @forelse($aduans as $aduan)
        <div class="border rounded p-3 mb-2 position-relative">

            {{-- LINK --}}
            <a href="{{ route('admin.dataaduan.show', $aduan->id) }}"
               class="stretched-link"></a>

            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <strong>{{ $aduan->kode_aduan }}</strong><br>
                    <small>
                        {{ $aduan->nama }} -
                        {{ \Carbon\Carbon::parse($aduan->tanggal)->format('d M Y') }}
                    </small><br>
                    <small>{{ $aduan->lokasi }}</small>
                </div>

                <div>
                    @if($aduan->status == 'selesai')
                        <span class="badge bg-success">SELESAI</span>
                    @elseif($aduan->status == 'diproses')
                        <span class="badge bg-primary">PROSES</span>
                    @else
                        <span class="badge bg-warning text-dark">DITOLAK</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <p class="text-center text-muted">Tidak ada data aduan</p>
    @endforelse
</div>

{{-- PLACEHOLDER DETAIL --}}
<div class="card p-4 text-center text-muted">
    Pilih aduan untuk melihat detail dan mengupdate status
</div>

@endsection
