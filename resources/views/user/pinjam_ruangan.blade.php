@extends('layouts.app')

@section('title', 'Pinjam Ruangan - SIRANA')

@section('content')
<div class="container">
    <h2 style="margin-bottom:20px;">🏢 Form Peminjaman Ruangan</h2>

    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="alert alert-warning" style="margin-bottom:15px;">
            ⏰ Jam operasional peminjaman ruangan: <strong>07:00 – 16:00</strong>.<br>
            📅 Hari <strong>Jumat, Sabtu, Minggu</strong> tidak tersedia untuk peminjaman oleh pengguna.
        </div>

        <form method="POST" action="{{ route('user.pinjam.ruangan.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>Pilih Ruangan</label>
                <select name="ruangan_id" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($ruanganList as $r)
                        <option value="{{ $r->id }}" {{ old('ruangan_id') == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan }} (Kap. {{ $r->kapasitas }})
                            {{ $r->khusus_pejabat ? ' - ⭐ KHUSUS PEJABAT' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('ruangan_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal') }}" required min="{{ date('Y-m-d') }}">
                <small style="color:#666;font-size:12px;">Jumat, Sabtu, dan Minggu tidak tersedia.</small>
                @error('tanggal') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Jam Mulai (07:00 – 16:00)</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}"
                           required min="07:00" max="16:00">
                </div>
                <div class="form-group">
                    <label>Jam Selesai (07:00 – 16:00)</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai') }}"
                           required min="07:00" max="16:00">
                </div>
            </div>
            <div class="form-group">
                <label>Keperluan</label>
                <textarea name="keperluan" rows="3" required placeholder="Contoh: Seminar Nasional Teknologi 2026">{{ old('keperluan') }}</textarea>
            </div>

            {{-- Upload + Preview Surat --}}
            <div class="form-group">
                <label>Upload Surat Permohonan (PDF/JPG/PNG)</label>
                <input type="file" name="surat" id="surat_input" accept=".pdf,.jpg,.jpeg,.png" required>
                @error('surat') <small class="text-danger">{{ $message }}</small> @enderror

                <div id="preview_area" style="margin-top:12px; display:none;">
                    <p style="font-size:13px; color:#555; margin-bottom:6px;">📄 Preview dokumen:</p>
                    <div id="preview_container"
                         style="border:1px solid #ddd; border-radius:8px; padding:10px; background:#fafafa; max-width:100%;"></div>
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

            <button type="submit" class="btn-submit">📤 Kirim Permohonan Ruangan</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // POIN 5: Validasi jam di sisi klien
    (function() {
        const jamMulai = document.getElementById('jam_mulai');
        const jamSelesai = document.getElementById('jam_selesai');

        function validateJam() {
            if (jamMulai.value && (jamMulai.value < '07:00' || jamMulai.value > '16:00')) {
                alert('Jam mulai harus antara 07:00 dan 16:00.');
                jamMulai.value = '';
            }
            if (jamSelesai.value && (jamSelesai.value < '07:00' || jamSelesai.value > '16:00')) {
                alert('Jam selesai harus antara 07:00 dan 16:00.');
                jamSelesai.value = '';
            }
            if (jamMulai.value && jamSelesai.value && jamSelesai.value <= jamMulai.value) {
                alert('Jam selesai harus lebih besar dari jam mulai.');
                jamSelesai.value = '';
            }
        }

        jamMulai.addEventListener('change', validateJam);
        jamSelesai.addEventListener('change', validateJam);
    })();

    // Preview surat (poin 2 & 3)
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