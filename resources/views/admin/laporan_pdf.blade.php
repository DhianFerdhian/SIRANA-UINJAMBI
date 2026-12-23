<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 5px; }
        p.periode { text-align: center; color: #555; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; }
        th { background: #e0e0e0; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Sarana dan Prasarana</h2>
    <p class="periode">Periode: {{ date('d/m/Y', strtotime($dari)) }} - {{ date('d/m/Y', strtotime($sampai)) }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Peminjam</th><th>Ruangan</th><th>Barang</th>
                <th>Tanggal</th><th>Jam</th><th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $d)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $d->user->nama ?? '-' }}</td>
                    <td>{{ $d->ruangan->nama_ruangan ?? '-' }}</td>
                    <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                    <td>{{ date('d/m/Y', strtotime($d->tanggal)) }}</td>
                    <td>{{ substr($d->jam_mulai,0,5) }} - {{ substr($d->jam_selesai,0,5) }}</td>
                    <td>{{ $d->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>