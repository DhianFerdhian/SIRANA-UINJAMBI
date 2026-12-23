
@extends('layouts.app')

@section('title', 'Riwayat - SIRANA')

@section('content')

<style>
    .pengembalian-sudah {
        font-size: 11px;
        color: #28a745;
    }

    .pengembalian-belum {
        font-size: 11px;
        color: #dc3545;
    }
</style>

<div class="container">

    <h2>📋 Riwayat Peminjaman Saya</h2>

    {{-- Notifikasi berhasil --}}
    @if (session('success'))
        <div class="alert alert-success">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi gagal --}}
    @if (session('error'))
        <div class="alert alert-error">
            ⚠️ {{ session('error') }}
        </div>
    @endif

    <div class="card">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Ruangan</th>
                    <th>Barang</th>
                    <th>Tanggal</th>
                    <th>Jam / Rentang</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($data as $d)

                    <tr>

                        {{-- Nomor --}}
                        <td>
                            {{ $loop->iteration }}
                        </td>

                        {{-- Nama ruangan --}}
                        <td>
                            {{ $d->ruangan->nama_ruangan ?? '-' }}
                        </td>

                        {{-- Nama barang dan status pengembalian --}}
                        <td>

                            {{ $d->barang->nama_barang ?? '-' }}

                            @if ($d->jumlah_barang)
                                ({{ $d->jumlah_barang }})
                            @endif

                            @if ($d->barang_id)

                                <br>

                                @php
                                    $sudahDikembalikan =
                                        ($d->status_pengembalian ?? 'belum') === 'sudah';
                                @endphp

                                <small class="{{ $sudahDikembalikan ? 'pengembalian-sudah' : 'pengembalian-belum' }}">

                                    {{ $sudahDikembalikan
                                        ? '✅ Sudah Dikembalikan'
                                        : '❌ Belum Dikembalikan' }}

                                </small>

                            @endif

                        </td>

                        {{-- Tanggal peminjaman --}}
                        <td>

                            {{ date('d/m/Y', strtotime($d->tanggal)) }}

                            @if ($d->tanggal_selesai)

                                <br>

                                <small>
                                    s/d {{ date('d/m/Y', strtotime($d->tanggal_selesai)) }}
                                </small>

                            @endif

                        </td>

                        {{-- Jam peminjaman --}}
                        <td>

                            @if ($d->ruangan_id)

                                {{ substr($d->jam_mulai, 0, 5) . ' - ' . substr($d->jam_selesai, 0, 5) }}

                            @else

                                <small>Harian</small>

                            @endif

                        </td>

                        {{-- Status peminjaman --}}
                        <td>

                            <span class="badge badge-{{ $d->status }}">
                                {{ $d->status }}
                            </span>

                        </td>

                        {{-- Tombol pembatalan --}}
                        <td>

                            @if ($d->status === 'pending')

                                <a
                                    href="{{ route('user.riwayat.batal', $d->id) }}"
                                    class="btn btn-danger"
                                    onclick="return confirm('Batalkan peminjaman ini?')"
                                >
                                    🗑️ Batal
                                </a>

                            @else

                                <span style="color: #888; font-size: 12px;">
                                    -
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="7"
                            style="text-align: center; padding: 30px; color: #888;"
                        >
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
