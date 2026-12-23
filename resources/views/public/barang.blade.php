@extends('layouts.public')

@section('title', 'Barang - SIRANA UIN STS Jambi')

@section('content')
<section class="container" style="margin-top: 30px;">
    <h2 class="section-title">📦 Daftar Barang Tersedia</h2>
    <div class="ruangan-grid">
        @if ($barangList->count() > 0)
            @foreach ($barangList as $b)
                <div class="ruangan-card" style="border-top-color: #28a745;">
                    @if ($b->foto && file_exists(public_path('storage/'.$b->foto)))
                        <div class="ruangan-img-wrapper">
                            <img src="{{ asset('storage/'.$b->foto) }}"
                                alt="{{ $b->nama_barang }}"
                                loading="lazy"
                                style="cursor:zoom-in;"
                                onclick="openLightbox('{{ asset('storage/'.$b->foto) }}', '{{ basename($b->foto) }}')">
                        </div>
                    @else
                        <div class="ruangan-img-placeholder" style="background:#e8f5e9;">📦</div>
                    @endif
                    <h3>{{ $b->nama_barang }}</h3>
                    <p>📝 {{ $b->keterangan ?: 'Barang inventaris kampus' }}</p>
                    <p>📊 Stok: <strong>{{ $b->stok }}</strong> unit</p>
                    @if ($b->stok > 0)
                        <span class="status-badge" style="background:#d4edda;color:#155724;">✅ Tersedia</span>
                    @else
                        <span class="status-badge" style="background:#f8d7da;color:#721c24;">❌ Habis</span>
                    @endif
                    <a href="{{ route('barang', ['kalender' => $b->id]) }}#kalender" class="btn btn-primary" style="margin-top:10px; font-size:12px; padding:6px 14px; border-radius:20px;">
                        📅 Lihat Kalender
                    </a>
                </div>
            @endforeach
        @endif
    </div>
</section>

<section class="container" id="kalender" style="margin-bottom: 40px;">
    <h2 class="section-title">📅 Kalender Jadwal Per Barang</h2>
    <p style="text-align:center;color:#666;margin-bottom:20px;">Geser untuk melihat jadwal masing-masing barang</p>

    <div class="kalender-carousel-container" style="position: relative;">
        <div class="kalender-slider" id="kalenderSlider">
            @foreach ($jadwalPerBarang as $bid => $data)
                @php
                    $info = $data['info'];
                    $booked = $data['booked'];
                @endphp
                <div class="kalender-slide" id="slide-barang-{{ $bid }}">
                    <div class="kalender-slide-header">
                        <h3>{{ $info->nama_barang }}</h3>
                        <p>{{ $bulanIndo[$bulan] ?? '' }} {{ $tahun }} • Stok: {{ $info->stok }} unit</p>
                    </div>

                    <div class="kalender">
                        <div class="header">Sen</div><div class="header">Sel</div><div class="header">Rab</div>
                        <div class="header">Kam</div><div class="header">Jum</div><div class="header">Sab</div>
                        <div class="header">Min</div>

                        @for ($i = 1; $i < $startDay; $i++)
                            <div class="day empty"></div>
                        @endfor

                        @for ($d = 1; $d <= $daysInMonth; $d++)
                            @php
                                $tgl = sprintf("%04d-%02d-%02d", $tahun, $bulan, $d);
                                $isBooked = isset($booked[$tgl]);
                                $isToday  = ($tgl === date('Y-m-d'));
                                $hari     = (int) date('N', strtotime($tgl));

                                $kelasHari = 'available';
                                if ($isBooked) {
                                    $kelasHari = 'booked';
                                } elseif ($hari === 5) {
                                    $kelasHari = 'friday';
                                } elseif (in_array($hari, [6, 7], true)) {
                                    $kelasHari = 'weekend';
                                }
                            @endphp
                            <div class="day {{ $kelasHari }} {{ $isToday ? 'today' : '' }}">
                                <strong>{{ $d }}</strong>
                                @if ($isBooked)
                                    <div class="event-list">
                                        @foreach ($booked[$tgl] as $ev)
                                            @php
                                                $peminjam = $ev->user && $ev->user->organisasi ? $ev->user->organisasi : ($ev->user->nama ?? '-');
                                                $tglMulai = date('d/m', strtotime($ev->tanggal));
                                                $tglSelesai = $ev->tanggal_selesai ? date('d/m', strtotime($ev->tanggal_selesai)) : $tglMulai;
                                            @endphp
                                            <div class="event-item" style="background:#dc3545;">
                                                <strong>{{ $ev->keperluan ?? '-' }}</strong>
                                                <span>🏢 {{ $peminjam }}</span>
                                                <span>📅 {{ $tglMulai }} - {{ $tglSelesai }}</span>
                                                <span>📦 {{ $ev->jumlah_barang }} unit</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($hari === 5)
                                    <div class="empty-label" style="color:#856404;">🟠 Jumat (WFH)</div>
                                @elseif (in_array($hari, [6, 7], true))
                                    <div class="empty-label" style="color:#dc3545;">🔴 Libur</div>
                                @else
                                    <div class="empty-label">✅ Kosong</div>
                                @endif
                            </div>
                        @endfor
                    </div>
                </div>
            @endforeach
        </div>

        <button class="carousel-btn absolute-left" id="btnPrev" onclick="moveSlide(-1)">&#10094;</button>
        <button class="carousel-btn absolute-right" id="btnNext" onclick="moveSlide(1)">&#10095;</button>

        <div class="carousel-nav" style="justify-content: center; margin-top: 15px;">
            <div class="carousel-indicators" id="carouselIndicators"></div>
        </div>

        <div class="kalender-legend" style="margin-top:20px; flex-wrap:wrap; gap:15px;">
            <span><span class="dot dot-available"></span> Kosong</span>
            <span><span class="dot dot-booked"></span> Barang Dipinjam</span>
            <span><span class="dot dot-friday"></span> Jumat (WFH)</span>
            <span><span class="dot dot-weekend"></span> Libur (Sabtu–Minggu)</span>
            <span><span class="dot dot-today"></span> Hari Ini</span>
        </div>

        <div style="text-align: center; margin-top: 20px;">
            @php
                $prevBulan = $bulan - 1; $prevTahun = $tahun;
                if ($prevBulan < 1) { $prevBulan = 12; $prevTahun--; }
                $nextBulan = $bulan + 1; $nextTahun = $tahun;
                if ($nextBulan > 12) { $nextBulan = 1; $nextTahun++; }
            @endphp
            <a href="{{ route('barang', ['bulan' => $prevBulan, 'tahun' => $prevTahun]) }}" class="nav-btn" style="margin-right:10px;">← Bulan Lalu</a>
            <a href="{{ route('barang', ['bulan' => $nextBulan, 'tahun' => $nextTahun]) }}" class="nav-btn">Bulan Depan →</a>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .absolute-left, .absolute-right {
        position: absolute; top: 50%; transform: translateY(-50%);
        z-index: 10; padding: 10px 15px; border-radius: 50%;
        background: #1a3d7c; color: white; border: none; font-size: 20px;
        cursor: pointer; box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: background 0.2s, transform 0.2s;
    }
    .absolute-left { left: 10px; }
    .absolute-right { right: 10px; }
    .absolute-left:hover, .absolute-right:hover {
        background: #0f2a5a; transform: translateY(-50%) scale(1.1);
    }
    .absolute-left:disabled, .absolute-right:disabled {
        background: #ccc; cursor: not-allowed; transform: translateY(-50%);
    }

    /* Warna Jumat (oranye) & Sabtu-Minggu (merah) */
    .kalender .day.friday {
        background: #fff7ed; border-color: #fdba74;
    }
    .kalender .day.weekend {
        background: #fef2f2; border-color: #fca5a5;
    }
    .kalender .day.friday strong { color: #b45309; }
    .kalender .day.weekend strong { color: #b91c1c; }
    .dot-friday { background: #fdba74; border: 1px solid #b45309; }
    .dot-weekend { background: #fca5a5; border: 1px solid #b91c1c; }
</style>
@endpush

@push('scripts')
<script>
    const slider = document.getElementById('kalenderSlider');
    const totalSlides = Number("{{ count($jadwalPerBarang) }}");
    let currentSlide = 0;

    const indicatorsContainer = document.getElementById('carouselIndicators');
    for (let i = 0; i < totalSlides; i++) {
        const dot = document.createElement('div');
        dot.classList.add('carousel-dot');
        if (i === 0) dot.classList.add('active');
        dot.onclick = () => goToSlide(i);
        indicatorsContainer.appendChild(dot);
    }

    function updateCarousel() {
        slider.style.transform = `translateX(-${currentSlide * 100}%)`;
        const dots = document.querySelectorAll('.carousel-dot');
        dots.forEach((dot, index) => {
            if (index === currentSlide) dot.classList.add('active');
            else dot.classList.remove('active');
        });
        document.getElementById('btnPrev').disabled = (currentSlide === 0);
        document.getElementById('btnNext').disabled = (currentSlide === totalSlides - 1);
    }

    function moveSlide(direction) {
        currentSlide += direction;
        if (currentSlide < 0) currentSlide = 0;
        if (currentSlide >= totalSlides) currentSlide = totalSlides - 1;
        updateCarousel();
    }

    function goToSlide(index) {
        currentSlide = index;
        updateCarousel();
    }

    const urutanBarang = JSON.parse('{!! json_encode(array_map("intval", array_keys($jadwalPerBarang))) !!}');
    const kalenderAktif = Number("{{ (int) $kalenderAktif }}");

    if (kalenderAktif > 0) {
        const index = urutanBarang.indexOf(kalenderAktif);
        if (index >= 0) {
            currentSlide = index;
            updateCarousel();
            setTimeout(() => {
                document.getElementById('kalender').scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 100);
        }
    }

    updateCarousel();
</script>
@endpush