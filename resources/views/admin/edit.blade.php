@extends('layouts.app')

@section('title', 'Edit Peminjaman - SIRANA')

@section('content')
<div class="container">
    <h2>✏️ Edit Peminjaman #{{ $d->id }}</h2>

    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <div class="card">
        {{-- POIN 3: Dokumen ditampilkan di bagian atas, tidak langsung diunduh --}}
        @if ($d->surat)
            @php
                $suratUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($d->surat);
                $isPdf    = str_ends_with(strtolower($d->surat), '.pdf');
                $isImage  = preg_match('/\.(jpg|jpeg|png)$/i', $d->surat);
            @endphp

            <div style="margin-bottom:20px; padding:15px; border:1px solid #e5e7eb; border-radius:10px; background:#f9fafb;">
                <h4 style="margin:0 0 10px 0; color:#1a3d7c;">📄 Dokumen Surat Permohonan</h4>

                @if ($isImage)
                    <img src="{{ $suratUrl }}" alt="Surat Permohonan"
                         style="max-width:100%; max-height:400px; border-radius:8px; border:1px solid #ddd; display:block;">
                @elseif ($isPdf)
                    <iframe src="{{ $suratUrl }}"
                            style="width:100%; height:400px; border:1px solid #ddd; border-radius:8px;"></iframe>
                @else
                    <p style="color:#666;">Dokumen tidak dapat ditampilkan sebagai preview.</p>
                @endif

                <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
                    <a href="{{ $suratUrl }}" target="_blank" rel="noopener" class="btn btn-primary">
                        🔍 Buka di Tab Baru
                    </a>
                    <a href="{{ $suratUrl }}" download class="btn btn-success">
                        ⬇️ Unduh
                    </a>
                </div>
            </div>
        @else
            <p style="color:#999; margin-bottom:20px;">Tidak ada dokumen surat.</p>
        @endif

        <form method="POST" action="{{ route('admin.edit.update', $d->id) }}">
            @csrf
            <div class="form-group">
                <label>Ruangan</label>
                <select name="ruangan_id">
                    <option value="">-- Tidak memilih --</option>
                    @foreach ($ruanganList as $r)
                        <option value="{{ $r->id }}" {{ $d->ruangan_id == $r->id ? 'selected' : '' }}>
                            {{ $r->nama_ruangan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Barang</label>
                <select name="barang_id">
                    <option value="">-- Tidak memilih --</option>
                    @foreach ($barangList as $b)
                        <option value="{{ $b->id }}" {{ $d->barang_id == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Barang</label>
                <input type="number" name="jumlah_barang" value="{{ $d->jumlah_barang }}" min="0">
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="{{ $d->tanggal }}" required>
            </div>
            <div class="form-group">
                <label>Tanggal Selesai (untuk barang)</label>
                <input type="date" name="tanggal_selesai" value="{{ $d->tanggal_selesai }}">
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div class="form-group">
                    <label>Jam Mulai</label>
                    <input type="time" name="jam_mulai" value="{{ $d->jam_mulai }}" required>
                </div>
                <div class="form-group">
                    <label>Jam Selesai</label>
                    <input type="time" name="jam_selesai" value="{{ $d->jam_selesai }}" required>
                </div>
            </div>
            <div class="form-group">
                <label>Keperluan</label>
                <textarea name="keperluan" rows="3" required>{{ $d->keperluan }}</textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="pending" {{ $d->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ $d->status == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ $d->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary" style="padding:10px 20px;">← Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection