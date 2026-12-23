@extends('layouts.app')

@section('title', 'Dashboard - SIRANA')

@section('content')
<div class="container">
    <h2>Selamat Datang, {{ auth()->user()->nama }} 👋</h2>
    <p style="color:#666;margin:10px 0 25px;">Silakan ajukan peminjaman ruangan atau barang kampus.</p>

    <div class="stat-grid">
        <div class="stat-card"><div class="stat-info"><h3>{{ $total }}</h3><p>Total Peminjaman</p></div></div>
        <div class="stat-card stat-warning"><div class="stat-info"><h3>{{ $pending }}</h3><p>Menunggu ACC</p></div></div>
        <div class="stat-card stat-success"><div class="stat-info"><h3>{{ $disetujui }}</h3><p>Disetujui</p></div></div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:15px;margin-bottom:20px;">
        <a href="{{ route('user.pinjam.ruangan') }}" class="menu-card" style="border-top-color: #1a3d7c;"><h3>🏢 Ajukan Ruangan</h3></a>
        <a href="{{ route('user.pinjam.barang') }}" class="menu-card" style="border-top-color: #28a745;"><h3>📦 Ajukan Barang</h3></a>
        <a href="{{ route('user.riwayat') }}" class="menu-card" style="border-top-color: #ffc107;"><h3>📋 Riwayat Saya</h3></a>
        <a href="{{ route('user.chat') }}" class="menu-card" style="border-top-color: #17a2b8;"><h3>💬 Chat Admin</h3></a>
    </div>

    <div class="card">
        <h3>Jadwal Ruangan Terdekat</h3>
        <table>
            <thead><tr><th>Ruangan</th><th>Tanggal</th><th>Jam</th><th>Keperluan</th></tr></thead>
            <tbody>
                @forelse ($jadwal as $j)
                    <tr>
                        <td>{{ $j->ruangan->nama_ruangan ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($j->tanggal)) }}</td>
                        <td>{{ substr($j->jam_mulai,0,5).' - '.substr($j->jam_selesai,0,5) }}</td>
                        <td>{{ $j->keperluan }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" style="text-align:center;padding:20px;color:#888;">Belum ada jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection