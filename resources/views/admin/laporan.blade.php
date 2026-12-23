@extends('layouts.app')

@section('title', 'Laporan - SIRANA')

@section('content')
<div class="container">
    <h2>📊 Laporan Peminjaman</h2>

    <div class="card">
        <form method="GET" style="display:grid; grid-template-columns:1fr 1fr auto auto auto; gap:10px; align-items:end; flex-wrap:wrap;">
            <div class="form-group" style="margin:0;">
                <label>Dari Tanggal</label>
                <input type="date" name="dari" value="{{ $dari }}">
            </div>
            <div class="form-group" style="margin:0;">
                <label>Sampai Tanggal</label>
                <input type="date" name="sampai" value="{{ $sampai }}">
            </div>
            <button type="submit" class="btn-submit">🔍 Filter</button>
            <a href="{{ route('admin.laporan.export', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-success" style="padding:10px 20px;">📥 Export CSV</a>
            <a href="{{ route('admin.laporan.pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-danger" style="padding:10px 20px;">📄 Export PDF</a>
        </form>
    </div>

    <div class="stat-grid">
        <div class="stat-card"><div class="stat-info"><h3>{{ $total }}</h3><p>Total</p></div></div>
        <div class="stat-card stat-success"><div class="stat-info"><h3>{{ $disetujui }}</h3><p>Disetujui</p></div></div>
        <div class="stat-card stat-warning"><div class="stat-info"><h3>{{ $pending }}</h3><p>Pending</p></div></div>
        <div class="stat-card stat-danger"><div class="stat-info"><h3>{{ $ditolak }}</h3><p>Ditolak</p></div></div>
    </div>

    <div class="card">
        <h3>Data Peminjaman ({{ date('d/m/Y', strtotime($dari)) }} - {{ date('d/m/Y', strtotime($sampai)) }})</h3>
        <table>
            <thead>
                <tr><th>No</th><th>Peminjam</th><th>Ruangan</th><th>Barang</th><th>Tanggal</th><th>Jam</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($data as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->user->nama ?? '-' }}</td>
                        <td>{{ $d->ruangan->nama_ruangan ?? '-' }}</td>
                        <td>{{ $d->barang->nama_barang ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($d->tanggal)) }}</td>
                        <td>{{ substr($d->jam_mulai,0,5).' - '.substr($d->jam_selesai,0,5) }}</td>
                        <td><span class="badge badge-{{ $d->status }}">{{ $d->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="text-align:center;padding:30px;color:#888;">Tidak ada data pada rentang tanggal ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection