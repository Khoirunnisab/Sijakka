<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aduan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2, h4 { text-align: center; margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }
        th { background-color: #f2f2f2; text-align: center; }
        .info { margin-top: 10px; }
    </style>
</head>
<body>

    <h2>LAPORAN ADUAN FASILITAS DAERAH KLATEN</h2>
    <h4>Sistem Informasi Pengaduan Masyarakat</h4>

    <div class="info">
        <strong>Periode:</strong>
        {{ $request->tanggal_dari ?? '-' }} s/d {{ $request->tanggal_sampai ?? '-' }} <br>
        <strong>Status:</strong> {{ $request->status ?? 'Semua' }} <br>
    </div>

    <table>
        <thead>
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
            @foreach ($aduans as $item)
            <tr>
                <td align="center">{{ $loop->iteration }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->kategoriFasilitas->nama_kategori ?? '-' }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ $item->deskripsi }}</td>
                <td align="center">{{ strtoupper($item->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br><br>
    <table width="100%" style="border:0">
        <tr>
            <td width="70%"></td>
            <td align="center">
                <p>{{ now()->format('d M Y') }}</p>
                <br><br><br>
                <p><strong>Admin</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>
