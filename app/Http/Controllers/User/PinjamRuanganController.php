<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PinjamRuanganController extends Controller
{
    public function create()
    {
        $userKategori = Auth::user()->kategori_peminjam ?? 'mahasiswa';

        if ($userKategori === 'pejabat') {
            $ruanganList = Ruangan::where('status', 'tersedia')
                ->orderBy('urutan')->orderBy('nama_ruangan')->get();
        } else {
            $ruanganList = Ruangan::where('status', 'tersedia')
                ->where(function ($q) {
                    $q->where('khusus_pejabat', false)->orWhereNull('khusus_pejabat');
                })
                ->orderBy('urutan')->orderBy('nama_ruangan')->get();
        }

        return view('user.pinjam_ruangan', compact('ruanganList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruangan_id'   => ['required', 'exists:ruangan,id'],
            'tanggal'      => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai'    => ['required', 'date_format:H:i'],
            'jam_selesai'  => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'keperluan'    => ['required', 'string'],
            'surat'        => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'jam_mulai.date_format'   => 'Format jam mulai tidak valid (HH:MM).',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid (HH:MM).',
        ]);

        // POIN 5: Batasi jam operasional 07:00 - 16:00
        $jamMulai   = $request->jam_mulai;
        $jamSelesai = $request->jam_selesai;

        if ($jamMulai < '07:00' || $jamSelesai > '16:00') {
            return back()
                ->with('error', 'Jam peminjaman ruangan dibatasi antara 07:00 sampai 16:00.')
                ->withInput();
        }

        // POIN 6: User tidak boleh meminjam Jumat, Sabtu, Minggu
        $hari = (int) date('N', strtotime($request->tanggal)); // 1=Senin ... 7=Minggu
        if (in_array($hari, [5, 6, 7], true)) {
            return back()
                ->with('error', 'Peminjaman ruangan oleh pengguna tidak tersedia pada hari Jumat, Sabtu, dan Minggu.')
                ->withInput();
        }

        $uid = Auth::id();
        $userKategori = Auth::user()->kategori_peminjam ?? 'mahasiswa';
        $ruangan = Ruangan::findOrFail($request->ruangan_id);

        if ($ruangan->khusus_pejabat && $userKategori !== 'pejabat') {
            return back()->with('error', 'Maaf, ruangan ini khusus untuk Pejabat. Akun Anda tidak diizinkan meminjam.');
        }

        DB::beginTransaction();
        try {
            $cek = Peminjaman::where('ruangan_id', $request->ruangan_id)
                ->where('tanggal', $request->tanggal)
                ->whereIn('status', ['pending', 'disetujui'])
                ->where(function ($q) use ($request) {
                    $q->where('jam_mulai', '<', $request->jam_selesai)
                      ->where('jam_selesai', '>', $request->jam_mulai);
                })
                ->lockForUpdate()
                ->exists();

            if ($cek) {
                throw new \Exception('Maaf, jadwal ruangan bentrok dengan peminjaman lain!');
            }

            $surat = $request->file('surat')->store('surat', 'public');

            Peminjaman::create([
                'user_id'       => $uid,
                'ruangan_id'    => $request->ruangan_id,
                'barang_id'     => null,
                'jumlah_barang' => 0,
                'tanggal'       => $request->tanggal,
                'jam_mulai'     => $request->jam_mulai,
                'jam_selesai'   => $request->jam_selesai,
                'keperluan'     => $request->keperluan,
                'surat'         => $surat,
                'status'        => 'pending',
            ]);

            DB::commit();
            return redirect()->route('user.riwayat')
                ->with('success', 'Permohonan berhasil dikirim! Menunggu ACC admin.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}