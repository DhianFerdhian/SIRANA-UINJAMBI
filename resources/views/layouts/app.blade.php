<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIRANA')</title>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    @stack('styles')
</head>
<body>

<div class="navbar">
    <div><strong>🏛️ SIRANA - UIN SULTHAN THAHA SAIFUDDIN JAMBI</strong></div>
    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>

        @auth
            @if (auth()->user()->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard & Peminjaman</a>
                <a href="{{ route('admin.data_master') }}" class="{{ request()->routeIs('admin.data_master') ? 'active' : '' }}">Data Master</a>
                <a href="{{ route('admin.laporan') }}" class="{{ request()->routeIs('admin.laporan') ? 'active' : '' }}">Laporan</a>
                <a href="{{ route('admin.kelola_user') }}" class="{{ request()->routeIs('admin.kelola_user') ? 'active' : '' }}">👥 Kelola User</a>
                <a href="{{ route('admin.chat') }}" class="{{ request()->routeIs('admin.chat') ? 'active' : '' }}" style="position:relative;">
                    💬 Chat
                    <span id="notif-badge" style="display:none; position:absolute; top:-6px; right:-12px; background:#dc3545; color:#fff; border-radius:50%; padding:2px 6px; font-size:10px; font-weight:bold;"></span>
                </a>
            @else
                <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('user.pinjam.ruangan') }}" class="{{ request()->routeIs('user.pinjam.ruangan') ? 'active' : '' }}">Pinjam Ruangan</a>
                <a href="{{ route('user.pinjam.barang') }}" class="{{ request()->routeIs('user.pinjam.barang') ? 'active' : '' }}">Pinjam Barang</a>
                <a href="{{ route('user.riwayat') }}" class="{{ request()->routeIs('user.riwayat') ? 'active' : '' }}">Riwayat</a>
                <a href="{{ route('user.chat') }}" class="{{ request()->routeIs('user.chat') ? 'active' : '' }}" style="position:relative;">
                    💬 Chat Admin
                    <span id="notif-badge" style="display:none; position:absolute; top:-6px; right:-12px; background:#dc3545; color:#fff; border-radius:50%; padding:2px 6px; font-size:10px; font-weight:bold;"></span>
                </a>
            @endif
        @endauth

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout-nav" style="cursor:pointer; border:none;">
                Logout ({{ auth()->user()->nama ?? '' }})
            </button>
        </form>
    </div>
</div>

@yield('content')

<footer class="footer-app">
    <p>© {{ date('Y') }} SIRANA - UIN SULTHAN THAHA SAIFUDDIN JAMBI</p>
</footer>

@stack('scripts')

@auth
<script>
// =====================================================
// POIN 7: Polling notifikasi chat + peminjaman + suara
// =====================================================
(function () {
    const notifUrl = "{{ url('/api/notif') }}";
    const soundUrl = "{{ asset('sounds/notif.mp3') }}";
    const role     = "{{ auth()->user()->role ?? 'peminjam' }}";

    let lastTotal = null;
    let soundEl = null;

    try { soundEl = new Audio(soundUrl); soundEl.preload = 'auto'; } catch (e) {}

    // Minta izin browser notification (sekali)
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission().catch(() => {});
    }

    function playSound() {
        if (soundEl) {
            soundEl.currentTime = 0;
            soundEl.play().catch(() => {
                // Autoplay diblokir browser sampai user berinteraksi
            });
        }
    }

    function showBrowserNotif(title, body) {
        if ('Notification' in window && Notification.permission === 'granted') {
            try {
                const n = new Notification(title, { body, icon: '/favicon.ico' });
                setTimeout(() => n.close(), 6000);
            } catch (e) {}
        }
    }

    function updateBadge(total, data) {
        const badge = document.getElementById('notif-badge');
        if (!badge) return;
        if (total > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = total;
        } else {
            badge.style.display = 'none';
        }

        // Judul tab ikut menampilkan jumlah
        if (total > 0) {
            document.title = `(${total}) @yield('title', 'SIRANA')`;
        }
    }

    function poll() {
        fetch(notifUrl, { headers: { 'Accept': 'application/json' }, credentials: 'same-origin' })
            .then(res => res.json())
            .then(data => {
                const total = Number(data.total ?? 0);
                updateBadge(total, data);

                if (lastTotal !== null && total > lastTotal) {
                    playSound();

                    const diffChat = (data.chat_count ?? 0);
                    const diffPem  = (data.peminjaman_count ?? 0);
                    let msg = [];
                    if (diffChat > 0) msg.push(`${diffChat} pesan baru`);
                    if (diffPem > 0)  msg.push(`${diffPem} peminjaman menunggu ACC`);
                    showBrowserNotif('SIRANA - Notifikasi Baru', msg.join(' • ') || 'Ada notifikasi baru');
                }

                lastTotal = total;
            })
            .catch(() => {});
    }

    // Polling awal & berkala
    poll();
    setInterval(poll, 5000);
})();
</script>
@endauth

</body>
</html>