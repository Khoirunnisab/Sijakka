<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Admin')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body { background: #f4f6f9; }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background: #a9a9a9;
            position: fixed;
        }

        .sidebar .logo {
            text-align: center;
            padding: 25px 10px;
        }

        .sidebar a {
            display: block;
            padding: 12px 25px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255,255,255,.2);
        }

        .content {
            margin-left: 240px;
        }

        .topbar {
            background: #6bbcff;
            padding: 12px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-stat {
            border-radius: 12px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 5px 15px rgba(0,0,0,.08);
        }

        .stat-number {
            font-size: 42px;
            font-weight: bold;
            color: #888;
        }
    </style>

    @stack('css')
</head>
<body>

{{-- SIDEBAR --}}
<div class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/logo sijakka.png') }}" width="80">
        <h6 class="text-white mt-2">SIJAKKA</h6>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="active">
        <i class="fa fa-home me-2"></i> Dashboard
    </a>
    <a href="{{ route('admin.dataaduan') }}">
        <i class="fa fa-file me-2"></i> Data aduan
    </a>
    <a href="{{ route('admin.kategorifasilitas') }}">
        <i class="fa fa-list me-2"></i> Kategori fasilitas
    </a>
    <a href="{{ route('admin.laporanaduan') }}">
        <i class="fa fa-flag me-2"></i> Laporan aduan
    </a>
</div>

{{-- CONTENT --}}
<div class="content">
    <div class="topbar">
        <span class="fw-semibold">@yield('page-title', 'Dashboard Admin')</span>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button class="btn btn-danger btn-sm">log out</button>
        </form>
    </div>

    <div class="container-fluid mt-4">
        @yield('content')
    </div>
</div>

</body>
</html>
