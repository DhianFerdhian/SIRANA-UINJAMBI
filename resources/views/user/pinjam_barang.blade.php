@extends('layouts.app')

@section('title', 'Pinjam Barang - SIRANA')

@section('content')
<div class="container">
    <h2 style="margin-bottom:20px;">📦 Form Peminjaman Barang</h2>

    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <div class="card">
        <form method="POST" action="{{ route('user.pinjam.barang.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Pilih Barang</label>
                <select name="barang_id" id="barang_select" required>
                    <option value="">-- Pilih Barang --</option>
                    @foreach ($barangList as $b)
                        <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" {{ old('barang_id') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Barang</label>
                <input type="number" name="jumlah_barang" id="jumlah" value="{{ old('jumlah_barang', 1) }}" min="1" required>
                <small id="info_stok" style="color:#666;font-size:12px;"></small>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal') }}" required min="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Tanggal Rencana Kembali</label>
                    <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required min="{{ date('Y-m-d') }}">
                </div>
            </div>
            <div class="form-group">
                <label>Keperluan</label>
                <textarea name="keperluan" rows="3" required placeholder="Contoh: Kebutuhan Konsumsi Kegiatan">{{ old('keperluan') }}</textarea>
            </div>

            {{-- POIN 2 & 3: Upload + Preview --}}
            <div class="form-group">
                <label>Upload Surat Permohonan (PDF/JPG/PNG)</label>
                <input type="file" name="surat" id="surat_input" accept=".pdf,.jpg,.jpeg,.png" required>

                {{-- Preview area --}}
                <div id="preview_area" style="margin-top:12px; display:none;">
                    <p style="font-size:13px; color:#555; margin-bottom:6px;">📄 Preview dokumen:</p>
                    <div id="preview_container"
                         style="border:1px solid #ddd; border-radius:8px; padding:10px; background:#fafafa; max-width:100%;">
                        {{-- Isi preview akan diisi oleh JS --}}
                    </div>
                    <div style="margin-top:8px; display:flex; gap:8px;">
                        <button type="button" id="btn_open_new_tab" class="btn btn-primary" style="display:none;">
                            🔍 Buka di Tab Baru
                        </button>
                        <button type="button" id="btn_remove_preview" class="btn btn-danger">
                            ✖ Hapus Preview
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">📤 Kirim Permohonan Barang</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Stok barang
    document.getElementById('barang_select').addEventListener('change', function() {
        const stok = this.options[this.selectedIndex].getAttribute('data-stok') || 0;
        document.getElementById('info_stok').textContent = stok ? 'Stok tersedia: ' + stok + ' unit' : '';
        document.getElementById('jumlah').max = stok;
    });

    // POIN 2 & 3: Preview file sebelum upload
    (function() {
        const input   = document.getElementById('surat_input');
        const area    = document.getElementById('preview_area');
        const container = document.getElementById('preview_container');
        const btnOpen = document.getElementById('btn_open_new_tab');
        const btnRemove = document.getElementById('btn_remove_preview');
        let currentUrl = null;

        function clearPreview() {
            if (currentUrl) {
                URL.revokeObjectURL(currentUrl);
                currentUrl = null;
            }
            container.innerHTML = '';
            area.style.display = 'none';
            btnOpen.style.display = 'none';
        }

        input.addEventListener('change', function() {
            clearPreview();
            const file = this.files && this.files[0];
            if (!file) return;

            currentUrl = URL.createObjectURL(file);
            const type = file.type || '';
            const name = file.name || '';

            if (type.startsWith('image/') || /\.(jpg|jpeg|png)$/i.test(name)) {
                // Preview gambar
                const img = document.createElement('img');
                img.src = currentUrl;
                img.alt = 'Preview surat';
                img.style.maxWidth = '100%';
                img.style.maxHeight = '400px';
                img.style.display = 'block';
                img.style.borderRadius = '6px';
                container.appendChild(img);
                btnOpen.style.display = 'inline-block';
            } else if (type === 'application/pdf' || /\.pdf$/i.test(name)) {
                // Preview PDF via iframe
                const iframe = document.createElement('iframe');
                iframe.src = currentUrl;
                iframe.style.width = '100%';
                iframe.style.height = '400px';
                iframe.style.border = 'none';
                iframe.style.borderRadius = '6px';
                container.appendChild(iframe);
                btnOpen.style.display = 'inline-block';
            } else {
                container.innerHTML = '<p style="color:#999;">Format tidak didukung untuk preview.</p>';
            }

            area.style.display = 'block';
        });

        btnOpen.addEventListener('click', function() {
            if (currentUrl) window.open(currentUrl, '_blank');
        });

        btnRemove.addEventListener('click', function() {
            input.value = '';
            clearPreview();
        });
    })();
</script>
@endpush