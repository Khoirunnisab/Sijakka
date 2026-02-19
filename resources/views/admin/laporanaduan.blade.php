@extends('layouts.sidebar')

@section('content')
<div class="container-fluid">

    {{-- Judul --}}
    <div class="card mb-3">
        <div class="card-body">
            <h4 class="mb-0">Laporan Aduan</h4>
            <small class="text-muted">Rekapitulasi data aduan fasilitas daerah</small>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.laporanaduan') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" class="form-control"
                               value="{{ request('tanggal_dari') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" class="form-control"
                               value="{{ request('tanggal_sampai') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="">Semua</option>
                            @foreach ($kategoriFasilitas as $kategori)
                                <option value="{{ $kategori->id }}"
                                    {{ request('kategori') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">Semua</option>
                            <option value="diproses" {{ request('status')=='diproses'?'selected':'' }}>Diproses</option>
                            <option value="selesai" {{ request('status')=='selesai'?'selected':'' }}>Selesai</option>
                            <option value="ditolak" {{ request('status')=='ditolak'?'selected':'' }}>Ditolak</option>
                        </select>
                    </div>
                </div>

                <div class="mt-3">
                    <button class="btn btn-primary">Tampilkan</button>
                    <a href="{{ route('admin.laporanaduanpdf', request()->query()) }}"
                    class="btn btn-success">
                    Cetak
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="row mb-3 text-center">
        <div class="col-md-2">
            <div class="card p-2">
                <strong>Total Aduan</strong>
                <h4>{{ $aduans->count() }}</h4>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-2">
                <strong>Diproses</strong>
                <h4>{{ $aduans->where('status','diproses')->count() }}</h4>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-2">
                <strong>Selesai</strong>
                <h4>{{ $aduans->where('status','selesai')->count() }}</h4>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card p-2">
                <strong>Ditolak</strong>
                <h4>{{ $aduans->where('status','ditolak')->count() }}</h4>
            </div>
        </div>
    </div>

    {{-- Tabel Data --}}
    <div class="card">
        <div class="card-body">
            <h5>Data Aduan</h5>
            <small class="text-muted">
                Periode:
                {{ request('tanggal_dari') ?? '-' }}
                s/d
                {{ request('tanggal_sampai') ?? '-' }}
            </small>

            <div class="table-responsive mt-3">
                <table class="table table-bordered table-striped">
                    <thead class="text-center">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Pelapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aduans as $item)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d M Y') }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kategoriFasilitas->nama_kategori ?? '-' }}</td>
                            <td>{{ $item->lokasi }}</td>
                            <td>{{ $item->deskripsi }}</td>
                            <td class="text-center">
                                <span class="badge 
                                    @if($item->status=='selesai') bg-success
                                    @elseif($item->status=='ditolak') bg-danger
                                    @else bg-warning text-dark @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">Data tidak ditemukan</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

{{-- Style Cetak --}}
<style>
@media print {
    button, form, .btn, nav, aside {
        display: none !important;
    }
    table {
        font-size: 12px;
    }
}
</style>
@endsection
