@extends('layouts.app')

@section('title', 'Data Master - SIRANA')

@section('content')
<div class="container">
    <h2 style="margin-bottom:20px;">🗂️ Data Master (Ruangan & Barang)</h2>

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">⚠️ {{ session('error') }}</div>
    @endif

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px;">

        {{-- KOLOM RUANGAN --}}
        <div>
            <div class="card">
                <h3>{{ $editRuangan ? '✏️ Edit Ruangan' : '➕ Tambah Ruangan' }}</h3>
                <form method="POST"
                      action="{{ $editRuangan ? route('admin.ruangan.update', $editRuangan->id) : route('admin.ruangan.store') }}"
                      enctype="multipart/form-data">
                    @csrf
                    @if ($editRuangan)
                        @method('POST')
                    @endif

                    <div class="form-group">
                        <label>Nama Ruangan</label>
                        <input type="text" name="nama_ruangan"
                               value="{{ $editRuangan->nama_ruangan ?? old('nama_ruangan') }}" required>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                        <div class="form-group">
                            <label>Kapasitas</label>
                            <input type="number" name="kapasitas"
                                   value="{{ $editRuangan->kapasitas ?? old('kapasitas', 50) }}" min="1">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="tersedia" {{ ($editRuangan->status ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="maintenance" {{ ($editRuangan->status ?? '') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="lokasi" value="{{ $editRuangan->lokasi ?? old('lokasi') }}">
                    </div>
                    <div class="form-group">
                        <label style="display:flex; align-items:center; gap:8px;">
                            <input type="checkbox" name="khusus_pejabat" value="1" style="width:auto;"
                                   {{ ($editRuangan->khusus_pejabat ?? false) ? 'checked' : '' }}>
                            <span>Ruangan Khusus Pejabat</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Urutan Tampil</label>
                        <input type="number" name="urutan" value="{{ $editRuangan->urutan ?? old('urutan', 0) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label>Foto Ruangan</label>
                        <input type="file" name="foto" accept="image/*">
                        @if ($editRuangan && $editRuangan->foto)
                            <br><small>Foto saat ini: <img src="{{ asset('storage/'.$editRuangan->foto) }}" style="height:40px;border-radius:4px;vertical-align:middle;"></small>
                        @endif
                    </div>
                    <button type="submit" class="btn-submit">💾 Simpan</button>
                    @if ($editRuangan)
                        <a href="{{ route('admin.data_master') }}" class="btn btn-primary" style="padding:10px 15px;">✖ Batal</a>
                    @endif
                </form>
            </div>

            <div class="card">
                <h3>📋 Daftar Ruangan</h3>
                <table>
                    <thead><tr><th>No</th><th>Urutan</th><th>Foto</th><th>Nama</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($ruanganList as $r)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $r->urutan }}</td>
                                <td>
                                    @if ($r->foto)
                                        <img src="{{ asset('storage/'.$r->foto) }}" style="width:50px;height:40px;object-fit:cover;border-radius:4px;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    {{ $r->nama_ruangan }}
                                    @if ($r->khusus_pejabat)
                                        <br><span class="badge badge-pending" style="font-size:10px;">⭐ Khusus Pejabat</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-{{ $r->status === 'tersedia' ? 'disetujui' : 'pending' }}">
                                        {{ $r->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.data_master', ['edit_ruangan' => $r->id]) }}" class="btn btn-warning">✏️</a>
                                    <a href="{{ route('admin.ruangan.toggle', $r->id) }}" class="btn btn-primary">🔄</a>
                                    <form action="{{ route('admin.ruangan.delete', $r->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" type="submit">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" style="text-align:center;color:#888;">Belum ada ruangan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- KOLOM BARANG --}}
        <div>
            <div class="card">
                <h3>{{ $editBarang ? '✏️ Edit Barang' : '➕ Tambah Barang' }}</h3>
                <form method="POST"
                      action="{{ $editBarang ? route('admin.barang.update', $editBarang->id) : route('admin.barang.store') }}"
                      enctype="multipart/form-data">
                    @csrf
                    @if ($editBarang)
                        @method('POST')
                    @endif

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang"
                               value="{{ $editBarang->nama_barang ?? old('nama_barang') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" name="stok"
                               value="{{ $editBarang->stok ?? old('stok', 1) }}" min="0">
                    </div>
                    <div class="form-group">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" value="{{ $editBarang->keterangan ?? old('keterangan') }}">
                    </div>
                    <div class="form-group">
                        <label>Foto Barang</label>
                        <input type="file" name="foto" accept="image/*">
                        @if ($editBarang && $editBarang->foto)
                            <br><small>Foto saat ini: <img src="{{ asset('storage/'.$editBarang->foto) }}" style="height:40px;border-radius:4px;vertical-align:middle;"></small>
                        @endif
                    </div>
                    <button type="submit" class="btn-submit">💾 Simpan</button>
                    @if ($editBarang)
                        <a href="{{ route('admin.data_master') }}" class="btn btn-primary" style="padding:10px 15px;">✖ Batal</a>
                    @endif
                </form>
            </div>

            <div class="card">
                <h3>📋 Daftar Barang</h3>
                <table>
                    <thead><tr><th>No</th><th>Foto</th><th>Nama</th><th>Stok</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($barangList as $b)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($b->foto)
                                        <img src="{{ asset('storage/'.$b->foto) }}" style="width:50px;height:40px;object-fit:cover;border-radius:4px;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $b->nama_barang }}</td>
                                <td>{{ $b->stok }} unit</td>
                                <td>
                                    <a href="{{ route('admin.data_master', ['edit_barang' => $b->id]) }}" class="btn btn-warning">✏️</a>
                                    <form action="{{ route('admin.barang.delete', $b->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger" type="submit">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" style="text-align:center;color:#888;">Belum ada barang.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection