@extends('layouts.app')

@section('title', 'Dashboard Admin - SIRANA')

@section('content')
<div class="container">
    <h2 style="margin-bottom:20px;">📊 Dashboard Admin</h2>

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    {{-- STATISTIK --}}
    <div class="stat-grid">
        <div class="stat-card"><div class="stat-info"><h3>{{ $total }}</h3><p>Total</p></div></div>
        <div class="stat-card stat-warning"><div class="stat-info"><h3>{{ $pending }}</h3><p>Pending</p></div></div>
        <div class="stat-card stat-success"><div class="stat-info"><h3>{{ $disetujui }}</h3><p>Disetujui</p></div></div>
        <div class="stat-card stat-danger"><div class="stat-info"><h3>{{ $ditolak }}</h3><p>Ditolak</p></div></div>
    </div>

    {{-- POIN 8: DAFTAR SEMUA PEMINJAMAN DULU (di atas) --}}
    <div class="card">
        <h3>📋 Daftar Semua Peminjaman Bulan {{ $bulan }} / {{ $tahun }}</h3>

        <form method="GET" style="display:flex; gap:10px; margin-bottom:15px; flex-wrap:wrap; align-items:center;">
            <label>Bulan:</label>
            <select name="bulan">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ $m }}" {{ $m == $bulan ? 'selected' : '' }}>{{ $m }}</option>
                @endfor
            </select>
            <label>Tahun:</label>
            <input type="number" name="tahun" value="{{ $tahun }}" style="width:100px;">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <button type="submit" class="btn btn-primary">Filter</button>
        </form>

        <div class="filter-tabs">
            <a href="?bulan={{ $bulan }}&tahun={{ $tahun }}&filter=semua" class="filter-tab {{ $filter == 'semua' ? 'active' : '' }}">Semua</a>
            <a href="?bulan={{ $bulan }}&tahun={{ $tahun }}&filter=pending" class="filter-tab {{ $filter == 'pending' ? 'active' : '' }}">⏳ Pending</a>
            <a href="?bulan={{ $bulan }}&tahun={{ $tahun }}&filter=disetujui" class="filter-tab {{ $filter == 'disetujui' ? 'active' : '' }}">✅ Disetujui</a>
            <a href="?bulan={{ $bulan }}&tahun={{ $tahun }}&filter=ditolak" class="filter-tab {{ $filter == 'ditolak' ? 'active' : '' }}">❌ Ditolak</a>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th><th>Peminjam</th><th>Organisasi</th><th>Ruangan</th><th>Barang</th>
                        <th>Tanggal</th><th>Jam / Rentang</th><th>Dokumen</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data as $d)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $d->user->nama ?? '-' }}
                                {{-- POIN 9: penanda jika peminjaman dibuat oleh admin --}}
                                @if ($d->user && in_array(strtolower($d->user->role ?? ''), ['admin', 'superadmin'], true))
                                    <span class="badge" style="background:#1a3d7c;color:#fff;font-size:10px;padding:2px 6px;vertical-align:middle;">Admin</span>
                                @endif
                            </td>
                            <td>{{ $d->organisasi ?: '-' }}</td>
                            <td>{{ $d->ruangan->nama_ruangan ?? '-' }}</td>
                            <td>
                                {{ $d->barang->nama_barang ?? '-' }}
                                @if ($d->jumlah_barang) ({{ $d->jumlah_barang }}) @endif
                                @if ($d->barang_id)
                                    @php
                                        $hariIni = date('Y-m-d');
                                        $tglKembali = $d->tanggal_selesai ?: $d->tanggal;
                                        $sudah = ($d->status_pengembalian ?? 'belum') === 'sudah';
                                        $lewat = $hariIni > $tglKembali;
                                    @endphp
                                    <br>
                                    @if ($sudah)
                                        <small style="font-size:11px;color:#28a745;">✅ Sudah Dikembalikan</small>
                                    @elseif ($d->status === 'disetujui' && $lewat)
                                        <small style="font-size:11px;color:#dc3545;">❌ Belum Dikembalikan (melewati tanggal)</small>
                                    @elseif ($d->status === 'pending')
                                        <small style="font-size:11px;color:#856404;">⏳ Menunggu ACC</small>
                                    @elseif ($d->status === 'disetujui')
                                        <small style="font-size:11px;color:#17a2b8;">📦 Sedang Digunakan</small>
                                    @endif
                                @endif
                            </td>
                            <td>
                                {{ date('d/m/Y', strtotime($d->tanggal)) }}
                                @if ($d->tanggal_selesai)
                                    <br><small>s/d {{ date('d/m/Y', strtotime($d->tanggal_selesai)) }}</small>
                                @endif
                            </td>
                            <td>
                                @if ($d->ruangan_id)
                                    {{ substr($d->jam_mulai, 0, 5) }}-{{ substr($d->jam_selesai, 0, 5) }}
                                @else
                                    <small>Harian</small>
                                @endif
                            </td>

                            {{-- POIN 3: Kolom Dokumen --}}
                            <td style="text-align:center;">
                                @if ($d->surat)
                                    @php
                                        $suratUrl = $d->surat_url;
                                        $tipe = $d->surat_is_pdf ? 'pdf' : ($d->surat_is_image ? 'image' : 'other');
                                    @endphp
                                    <button type="button" class="btn btn-primary" style="font-size:12px; padding:5px 10px;"
                                            onclick="openSuratModal('{{ $suratUrl }}', '{{ $tipe }}')">
                                        📄 Lihat
                                    </button>
                                @else
                                    <span style="color:#999;">-</span>
                                @endif
                            </td>

                            <td><span class="badge badge-{{ $d->status }}">{{ $d->status }}</span></td>
                            <td>
                                @if ($d->status === 'pending')
                                    <a href="{{ route('admin.proses.acc', $d->id) }}" class="btn btn-success">✓</a>
                                    <a href="{{ route('admin.proses.tolak', $d->id) }}" class="btn btn-danger">✗</a>
                                @endif
                                @if ($d->barang_id && $d->status === 'disetujui' && ($d->status_pengembalian ?? 'belum') === 'belum')
                                    <a href="{{ route('admin.proses.kembali', $d->id) }}" class="btn btn-primary" style="font-size:11px;" onclick="return confirm('Tandai barang ini sudah dikembalikan?')">↩️ Kembalikan</a>
                                @endif
                                <a href="{{ route('admin.edit', $d->id) }}" class="btn btn-warning">✏️</a>
                                <a href="{{ route('admin.proses.hapus', $d->id) }}" class="btn btn-danger" onclick="return confirm('Hapus?')">🗑️</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="10" style="text-align:center;padding:30px;color:#888;">Tidak ada data peminjaman pada bulan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- POIN 8: FORM BUAT PEMINJAMAN BARU DI BAWAH --}}
    <div class="card" style="margin-bottom:30px; background:#f0fdf4; border:1px solid #bbf7d0;">
        <h3>➕ Buat Peminjaman Baru (Khusus Admin)</h3>
        <form method="POST" action="{{ route('admin.dashboard.pinjam') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                <div class="form-group">
                    <label>Tipe Peminjaman</label>
                    <select name="tipe_pinjam" id="tipe_pinjam" required onchange="toggleForm()">
                        <option value="ruangan">Ruangan</option>
                        <option value="barang">Barang</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="disetujui">Langsung Disetujui</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>
            </div>

            <div id="form-ruangan">
                <div class="form-group">
                    <label>Pilih Ruangan</label>
                    <select name="ruangan_id">
                        @foreach ($ruanganList as $r)
                            <option value="{{ $r->id }}">{{ $r->nama_ruangan }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:15px;">
                    <div class="form-group"><label>Tanggal</label><input type="date" name="tanggal" required></div>
                    <div class="form-group"><label>Jam Mulai</label><input type="time" name="jam_mulai" required></div>
                    <div class="form-group"><label>Jam Selesai</label><input type="time" name="jam_selesai" required></div>
                </div>
            </div>

            <div id="form-barang" style="display:none;">
                <div style="display:grid; grid-template-columns:2fr 1fr; gap:15px;">
                    <div class="form-group">
                        <label>Pilih Barang</label>
                        <select name="barang_id">
                            @foreach ($barangList as $b)
                                <option value="{{ $b->id }}">{{ $b->nama_barang }} (Stok: {{ $b->stok }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Jumlah</label>
                        <input type="number" name="jumlah_barang" value="1" min="1">
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                    <div class="form-group"><label>Tanggal Pinjam</label><input type="date" name="tanggal" required></div>
                    <div class="form-group"><label>Tanggal Rencana Kembali</label><input type="date" name="tanggal_selesai" required></div>
                </div>
            </div>

            <div class="form-group">
                <label>Keperluan / Nama Acara</label>
                <textarea name="keperluan" rows="2" required></textarea>
            </div>
            <div class="form-group">
                <label>Nama Organisasi / Peminjam</label>
                <input type="text" name="organisasi" placeholder="Contoh: BEM UIN STS Jambi" required>
            </div>
            <button type="submit" class="btn-submit">💾 Simpan Peminjaman</button>
        </form>
    </div>
</div>

{{-- POIN 3: Modal Preview Surat --}}
<div id="suratModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); z-index:9999; align-items:center; justify-content:center;">
    <div style="background:#fff; border-radius:12px; padding:20px; max-width:90vw; max-height:90vh; overflow:auto; position:relative;">
        <button type="button" onclick="closeSuratModal()"
                style="position:absolute; top:10px; right:10px; background:#dc3545; color:#fff; border:none; border-radius:6px; padding:6px 12px; cursor:pointer; font-weight:600;">
            ✖ Tutup
        </button>
        <h3 style="margin:0 0 12px 0; color:#1a3d7c;">📄 Preview Surat</h3>
        <div id="suratModalContent" style="min-width:300px;"></div>
        <div style="margin-top:12px; display:flex; gap:8px; flex-wrap:wrap;">
            <a id="suratModalOpenNew" href="#" target="_blank" rel="noopener" class="btn btn-primary">🔍 Buka di Tab Baru</a>
            <a id="suratModalDownload" href="#" download class="btn btn-success">⬇️ Unduh</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleForm() {
        const tipe = document.getElementById('tipe_pinjam').value;
        document.getElementById('form-ruangan').style.display = (tipe === 'ruangan') ? 'block' : 'none';
        document.getElementById('form-barang').style.display = (tipe === 'barang') ? 'block' : 'none';
    }

    // POIN 3: Modal preview surat
    function openSuratModal(url, type) {
        const modal = document.getElementById('suratModal');
        const content = document.getElementById('suratModalContent');
        content.innerHTML = '';

        if (type === 'pdf') {
            const iframe = document.createElement('iframe');
            iframe.src = url;
            iframe.style.width = '80vw';
            iframe.style.height = '70vh';
            iframe.style.border = 'none';
            iframe.style.borderRadius = '8px';
            content.appendChild(iframe);
        } else if (type === 'image') {
            const img = document.createElement('img');
            img.src = url;
            img.style.maxWidth = '80vw';
            img.style.maxHeight = '70vh';
            img.style.borderRadius = '8px';
            img.style.display = 'block';
            content.appendChild(img);
        } else {
            content.innerHTML = '<p style="color:#666;">Preview tidak tersedia. Gunakan tombol di bawah.</p>';
        }

        document.getElementById('suratModalOpenNew').href = url;
        document.getElementById('suratModalDownload').href = url;
        modal.style.display = 'flex';
    }

    function closeSuratModal() {
        document.getElementById('suratModal').style.display = 'none';
        document.getElementById('suratModalContent').innerHTML = '';
    }
</script>
@endpush