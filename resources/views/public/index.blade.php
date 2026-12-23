@extends('layouts.public')

@section('title', 'Beranda - SIRANA UIN STS Jambi')

@section('content')
<section class="hero">
    <div class="hero-content">
        <h1>Sistem Informasi Peminjaman Sarana dan Prasarana</h1>
        <p>Ajukan peminjaman ruangan dan barang di lingkungan UIN Sulthan Thaha Saifuddin Jambi secara online, cepat, dan transparan.</p>
        <a href="{{ route('login') }}" class="btn-hero">Mulai Peminjaman →</a>
    </div>
</section>

<section class="container" style="margin-top: -40px; position: relative; z-index: 10;">
    <div class="stat-grid" style="grid-template-columns: repeat(3, 1fr);">
        <div class="stat-card" style="background:#fff; border-left-color:#1a3d7c;">
            <div class="stat-icon">🏢</div>
            <div class="stat-info"><h3>{{ $totalRuangan }}</h3><p>Ruangan Tersedia</p></div>
        </div>
        <div class="stat-card" style="background:#fff; border-left-color:#28a745;">
            <div class="stat-icon">📦</div>
            <div class="stat-info"><h3>{{ $totalBarang }}</h3><p>Jenis Barang Tersedia</p></div>
        </div>
        <div class="stat-card" style="background:#fff; border-left-color:#17a2b8;">
            <div class="stat-icon">✅</div>
            <div class="stat-info"><h3>{{ $totalPinjam }}</h3><p>Peminjaman Disetujui</p></div>
        </div>
    </div>
</section>

<section class="container" style="margin-top: 40px;">
    <h2 class="section-title">TENTANG SIRANA</h2>
    <div class="card" style="text-align: center; padding: 40px;">
        <p style="font-size: 16px; line-height: 1.8; color: #555; max-width: 800px; margin: 0 auto;">
            <strong>SIRANA (Sistem Informasi Peminjaman Sarana dan Prasarana)</strong> adalah platform digital yang dirancang untuk memudahkan seluruh civitas akademika UIN Sulthan Thaha Saifuddin Jambi dalam mengajukan peminjaman ruangan dan barang secara <strong>online, real-time, dan transparan</strong>.
            <br><br>
            Sistem ini menggantikan proses manual yang selama ini dilakukan, sehingga Anda dapat melihat ketersediaan jadwal, mengajukan permohonan, dan memantau status peminjaman kapan saja dan di mana saja.
        </p>
    </div>
</section>

<section class="container" style="margin-top: 40px;">
    <h2 class="section-title">Bagaimana Cara Meminjam?</h2>
    <div class="ruangan-grid" style="grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));">
        <div class="ruangan-card" style="border-top-color: #1a3d7c;">
            <div class="ruangan-icon">1️⃣</div>
            <h3>Daftar / Login</h3>
            <p>Buat akun atau masuk ke sistem menggunakan akun Anda.</p>
        </div>
        <div class="ruangan-card" style="border-top-color: #ffc107;">
            <div class="ruangan-icon">2️⃣</div>
            <h3>Pilih Jadwal</h3>
            <p>Lihat kalender ketersediaan ruangan atau barang.</p>
        </div>
        <div class="ruangan-card" style="border-top-color: #17a2b8;">
            <div class="ruangan-icon">3️⃣</div>
            <h3>Ajukan Form</h3>
            <p>Isi form peminjaman dan unggah surat permohonan.</p>
        </div>
        <div class="ruangan-card" style="border-top-color: #28a745;">
            <div class="ruangan-icon">4️⃣</div>
            <h3>Tunggu ACC</h3>
            <p>Admin akan memverifikasi dan menyetujui permohonan Anda.</p>
        </div>
    </div>
</section>

<section class="cta-section" style="margin-top: 40px;">
    <h2>Siap Mengajukan Peminjaman?</h2>
    <p>Bergabunglah sekarang dan nikmati kemudahan peminjaman secara online.</p>
    <a href="{{ route('register') }}" class="btn-hero">Daftar Akun</a>
    <a href="{{ route('login') }}" class="btn-hero btn-outline">Login</a>
</section>
@endsection