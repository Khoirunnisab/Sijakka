@extends('layouts.sidebar')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="container-fluid">

    {{-- Welcome --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5>Selamat Datang, {{ auth()->user()->name ?? 'Administrator' }}</h5>
        </div>
    </div>

    {{-- Total --}}
    <div class="card mb-4 text-center">
        <div class="card-body">
            <h6>Total Laporan</h6>
            <h1 class="fw-bold">{{ $totalAduan }}</h1>
        </div>
    </div>

    {{-- Status Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body text-center">
                    <h6>✔ Laporan Selesai</h6>
                    <h2>{{ $selesai }}</h2>
                    <a href="{{ route('admin.laporanaduan', ['status'=>'selesai']) }}" class="small">Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body text-center">
                    <h6>⏳ Dalam Proses</h6>
                    <h2>{{ $diproses }}</h2>
                    <a href="{{ route('admin.laporanaduan', ['status'=>'diproses']) }}" class="small">Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-danger h-100">
                <div class="card-body text-center">
                    <h6>✖ Ditolak</h6>
                    <h2>{{ $ditolak }}</h2>
                    <a href="{{ route('admin.laporanaduan', ['status'=>'ditolak']) }}" class="small">Detail</a>
                </div>
            </div>
        </div>

    </div>

    {{-- Grafik --}}
    <div class="card">
        <div class="card-body">
            <h6>Statistik Aduan per Bulan</h6>
            <canvas id="chartAduan" height="80"></canvas>
        </div>
    </div>

</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartAduan');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($statistik->pluck('bulan')->map(fn($b)=>\Carbon\Carbon::create()->month($b)->format('F'))) !!},
        datasets: [{
            label: 'Jumlah Aduan',
            data: {!! json_encode($statistik->pluck('total')) !!},
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

@endsection
