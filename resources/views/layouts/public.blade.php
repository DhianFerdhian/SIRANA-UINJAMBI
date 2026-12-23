<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIRANA')</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
    <style>
        /* Progress bar loading halaman */
        #page-progress {
            position: fixed; top: 0; left: 0; height: 3px; width: 0%;
            background: linear-gradient(90deg, #1a3d7c, #28a745);
            z-index: 99999; transition: width 0.25s ease, opacity 0.3s ease;
            opacity: 0;
        }
        #page-progress.active { opacity: 1; }

        /* Lightbox */
        #lightbox {
            display: none; position: fixed; inset: 0; z-index: 99998;
            background: rgba(0,0,0,0.85);
            align-items: center; justify-content: center;
            padding: 20px;
        }
        #lightbox.open { display: flex; }
        #lightbox img {
            max-width: 90vw; max-height: 80vh;
            border-radius: 10px; box-shadow: 0 10px 40px rgba(0,0,0,0.6);
            object-fit: contain; background: #fff;
        }
        #lightbox .lb-actions {
            position: absolute; bottom: 25px; left: 50%; transform: translateX(-50%);
            display: flex; gap: 10px;
        }
        #lightbox .lb-close {
            position: absolute; top: 20px; right: 25px;
            background: #dc3545; color: #fff; border: none; border-radius: 50%;
            width: 42px; height: 42px; font-size: 20px; cursor: pointer;
            font-weight: bold; box-shadow: 0 3px 10px rgba(0,0,0,0.4);
        }
        #lightbox .lb-btn {
            background: #1a3d7c; color: #fff; padding: 10px 18px;
            border-radius: 8px; text-decoration: none; font-weight: 600;
            font-size: 14px; border: none; cursor: pointer;
        }
        #lightbox .lb-btn.download { background: #28a745; }
    </style>
</head>
<body>

<div id="page-progress"></div>

<div class="navbar-public">
    <div class="logo">🏛️ SIRANA — UIN SULTHAN THAHA SAIFUDDIN JAMBI</div>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('ruangan') }}" class="{{ request()->routeIs('ruangan') ? 'active' : '' }}">Ruangan</a>
        <a href="{{ route('barang') }}" class="{{ request()->routeIs('barang') ? 'active' : '' }}">Barang</a>
        <a href="{{ route('login') }}" class="btn-login">Login</a>
        <a href="{{ route('register') }}" class="btn-register">Daftar</a>
    </div>
</div>

@yield('content')

<footer class="footer-public">
    <p>© {{ date('Y') }} SIRANA — Sistem Informasi Peminjaman Sarana dan Prasarana</p>
    <p>UIN Sulthan Thaha Saifuddin Jambi</p>
</footer>

{{-- Lightbox global untuk perbesar foto --}}
<div id="lightbox" onclick="if(event.target===this) closeLightbox()">
    <button class="lb-close" onclick="closeLightbox()">✖</button>
    <img id="lightbox-img" src="" alt="Preview">
    <div class="lb-actions">
        <a id="lightbox-download" class="lb-btn download" href="#" download>⬇️ Unduh</a>
        <button class="lb-btn" onclick="closeLightbox()">Tutup</button>
    </div>
</div>

<script>
// Progress bar: aktif saat klik link navigasi
(function () {
    const bar = document.getElementById('page-progress');
    let timer = null;

    function startProgress() {
        bar.classList.add('active');
        bar.style.width = '0%';
        let w = 0;
        clearInterval(timer);
        timer = setInterval(() => {
            w = Math.min(w + Math.random() * 12, 90);
            bar.style.width = w + '%';
        }, 200);
    }

    function finishProgress() {
        clearInterval(timer);
        bar.style.width = '100%';
        setTimeout(() => {
            bar.classList.remove('active');
            bar.style.width = '0%';
        }, 300);
    }

    document.addEventListener('click', function (e) {
        const a = e.target.closest('a');
        if (!a) return;
        const href = a.getAttribute('href') || '';
        if (href.startsWith('#') || a.target === '_blank' || href.startsWith('javascript')) return;
        startProgress();
    });

    document.addEventListener('submit', function () {
        startProgress();
    });

    window.addEventListener('pageshow', finishProgress);
    window.addEventListener('load', finishProgress);
    window.addEventListener('beforeunload', startProgress);
})();

// Lightbox: perbesar & unduh
function openLightbox(src, filename) {
    const lb = document.getElementById('lightbox');
    const img = document.getElementById('lightbox-img');
    const dl = document.getElementById('lightbox-download');
    img.src = src;
    dl.href = src;
    dl.download = filename || 'foto.jpg';
    lb.classList.add('open');
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.getElementById('lightbox-img').src = '';
}
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeLightbox();
});
</script>

@stack('scripts')
</body>
</html>