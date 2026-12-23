@extends('layouts.app')

@section('title', 'Kelola User - SIRANA')

@section('content')
<div class="container">
    <h2>👥 Kelola Pengguna</h2>

    @if (session('success'))
        <div class="alert alert-success">✅ {{ session('success') }}</div>
    @endif

    {{-- FORM EDIT USER --}}
    @if ($editData)
        <div class="card" style="border: 2px solid #1a3d7c; background: #f8fbff;">
            <h3 style="color:#1a3d7c; border-bottom-color:#1a3d7c;">✏️ Edit Pengguna: {{ $editData->nama }}</h3>
            <form method="POST" action="{{ route('admin.kelola_user.update', $editData->id) }}">
                @csrf

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ $editData->nama }}" required>
                    </div>
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" value="{{ $editData->username }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $editData->email }}">
                    </div>
                    <div class="form-group">
                        <label>NIM/NIK</label>
                        <input type="text" name="nim" value="{{ $editData->nim }}">
                    </div>
                    <div class="form-group">
                        <label>Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ $editData->no_hp }}">
                    </div>
                    <div class="form-group">
                        <label>Organisasi</label>
                        <input type="text" name="organisasi" value="{{ $editData->organisasi }}">
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" required>
                            <option value="pending" {{ $editData->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="aktif" {{ $editData->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="nonaktif" {{ $editData->status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori Peminjam</label>
                        <select name="kategori_peminjam" required>
                            <option value="mahasiswa" {{ $editData->kategori_peminjam === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
                            <option value="pejabat" {{ $editData->kategori_peminjam === 'pejabat' ? 'selected' : '' }}>Pejabat</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password Baru (opsional)</label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah">
                    </div>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="2">{{ $editData->alamat }}</textarea>
                </div>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
                    <a href="{{ route('admin.kelola_user') }}" class="btn btn-danger" style="padding:10px 20px;">✖ Batal</a>
                </div>
            </form>
        </div>
    @endif

    {{-- PENDING --}}
    <div class="card">
        <h3>⏳ Menunggu Persetujuan ({{ $pending->count() }})</h3>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama & Email</th><th>NIM / Organisasi</th><th>Kontak</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($pending as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $u->nama }}</strong><br>
                                <small>{{ $u->email }}</small><br>
                                <small>@{{ $u->username }}</small>
                            </td>
                            <td>{{ $u->nim }}<br><small>{{ $u->organisasi }}</small></td>
                            <td>📞 {{ $u->no_hp }}<br><small>{{ $u->alamat }}</small></td>
                            <td>
                                <a href="{{ route('admin.kelola_user.acc', $u->id) }}" class="btn btn-success" onclick="return confirm('ACC pengguna ini?')">✅ ACC</a>
                                <a href="{{ route('admin.kelola_user.hapus', $u->id) }}" class="btn btn-danger" onclick="return confirm('Tolak dan hapus pendaftaran ini?')">❌ Tolak</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:#888;">Tidak ada pendaftar baru.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- AKTIF --}}
    <div class="card">
        <h3>✅ Pengguna Aktif ({{ $aktif->count() }})</h3>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Username & Email</th><th>NIM / Organisasi</th><th>Kategori</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($aktif as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>@{{ $u->username }}<br><small>{{ $u->email }}</small></td>
                            <td>{{ $u->nim }}<br><small>{{ $u->organisasi }}</small></td>
                            <td>
                                @if ($u->kategori_peminjam === 'pejabat')
                                    <span class="badge" style="background:#ffc107;color:#333;">Pejabat</span>
                                @else
                                    <span class="badge" style="background:#1a3d7c;">Mahasiswa</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.kelola_user', ['edit' => $u->id]) }}" class="btn btn-warning">✏️ Edit</a>
                                <a href="{{ route('admin.kelola_user.toggle', $u->id) }}" class="btn btn-primary" onclick="return confirm('Nonaktifkan akun ini?')">⏸️ Nonaktifkan</a>
                                <a href="{{ route('admin.kelola_user.hapus', $u->id) }}" class="btn btn-danger" onclick="return confirm('Hapus permanen akun ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="text-align:center;color:#888;">Belum ada pengguna aktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- NONAKTIF --}}
    <div class="card">
        <h3>⏸️ Pengguna Nonaktif ({{ $nonaktif->count() }})</h3>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr><th>No</th><th>Nama</th><th>Username & Email</th><th>Kontak</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($nonaktif as $u)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $u->nama }}</td>
                            <td>@{{ $u->username }}<br><small>{{ $u->email }}</small></td>
                            <td>📞 {{ $u->no_hp }}<br><small>{{ $u->alamat }}</small></td>
                            <td>
                                <a href="{{ route('admin.kelola_user', ['edit' => $u->id]) }}" class="btn btn-warning">✏️ Edit</a>
                                <a href="{{ route('admin.kelola_user.toggle', $u->id) }}" class="btn btn-success" onclick="return confirm('Aktifkan kembali akun ini?')">▶️ Aktifkan</a>
                                <a href="{{ route('admin.kelola_user.hapus', $u->id) }}" class="btn btn-danger" onclick="return confirm('Hapus permanen akun ini?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" style="text-align:center;color:#888;">Tidak ada pengguna nonaktif.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection