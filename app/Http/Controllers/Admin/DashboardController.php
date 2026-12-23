<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Ruangan;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $total     = Peminjaman::count();
        $pending   = Peminjaman::where('status', 'pending')->count();
        $disetujui = Peminjaman::where('status', 'disetujui')->count();
        $ditolak   = Peminjaman::where('status', 'ditolak')->count();

        $bulan = (int) $request->query('bulan', date('m'));
        $tahun = (int) $request->query('tahun', date('Y'));
        if ($bulan < 1)  { $bulan = 12; $tahun--; }
        if ($bulan > 12) { $bulan = 1;  $tahun++; }

        $filter = $request->query('filter', 'semua');

        $query = Peminjaman::with(['user', 'ruangan', 'barang'])
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        if ($filter === 'pending')   $query->where('status', 'pending');
        if ($filter === 'disetujui') $query->where('status', 'disetujui');
        if ($filter === 'ditolak')   $query->where('status', 'ditolak');

        $data = $query->orderBy('tanggal')->orderBy('jam_mulai')->get();

        $ruanganList = Ruangan::where('status', 'tersedia')
            ->orderBy('urutan')->orderBy('nama_ruangan')->get();
        $barangList = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();

        return view('admin.dashboard', compact(
            'total', 'pending', 'disetujui', 'ditolak',
            'data', 'ruanganList', 'barangList',
            'bulan', 'tahun', 'filter'
        ));
    }

    public function storePeminjaman(Request $request)
    {
        // Validasi dasar
        $v = Validator::make($request->all(), [
            'tipe_pinjam' => ['required', 'in:ruangan,barang'],
            'tanggal'     => ['required', 'date'],
            'status'      => ['required', 'in:pending,disetujui'],
            'keperluan'   => ['required', 'string'],
            'organisasi'  => ['required', 'string'],
        ]);

        if ($v->fails()) {
            return back()->withErrors($v)->withInput()->with('error', 'Data belum lengkap: ' . $v->errors()->first());
        }

        DB::beginTransaction();
        try {
            $adminId = Auth::id();

            if ($request->tipe_pinjam === 'ruangan') {
                $v2 = Validator::make($request->all(), [
                    'ruangan_id'  => ['required', 'exists:ruangan,id'],
                    'jam_mulai'   => ['required'],
                    'jam_selesai' => ['required', 'after:jam_mulai'],
                ]);
                if ($v2->fails()) {
                    throw new \Exception('Data ruangan belum lengkap: ' . $v2->errors()->first());
                }

                $bentrok = Peminjaman::where('ruangan_id', $request->ruangan_id)
                    ->where('tanggal', $request->tanggal)
                    ->whereIn('status', ['pending', 'disetujui'])
                    ->where(function ($q) use ($request) {
                        $q->where('jam_mulai', '<', $request->jam_selesai)
                          ->where('jam_selesai', '>', $request->jam_mulai);
                    })
                    ->lockForUpdate()->count();

                if ($bentrok > 0) {
                    throw new \Exception('Jadwal ruangan bentrok!');
                }

                Peminjaman::create([
                    'user_id'       => $adminId,
                    'ruangan_id'    => $request->ruangan_id,
                    'barang_id'     => null,
                    'jumlah_barang' => 0,
                    'tanggal'       => $request->tanggal,
                    'tanggal_selesai' => null,
                    'jam_mulai'     => $request->jam_mulai,
                    'jam_selesai'   => $request->jam_selesai,
                    'keperluan'     => $request->keperluan,
                    'organisasi'    => $request->organisasi,
                    'status'        => $request->status,
                ]);
            } else {
                $v2 = Validator::make($request->all(), [
                    'barang_id'       => ['required', 'exists:barang,id'],
                    'jumlah_barang'   => ['required', 'integer', 'min:1'],
                    'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal'],
                ]);
                if ($v2->fails()) {
                    throw new \Exception('Data barang belum lengkap: ' . $v2->errors()->first());
                }

                $barang = Barang::lockForUpdate()->findOrFail($request->barang_id);
                if ($request->jumlah_barang > $barang->stok) {
                    throw new \Exception('Stok tidak cukup! Tersedia: ' . $barang->stok . ' unit.');
                }

                Peminjaman::create([
                    'user_id'         => $adminId,
                    'ruangan_id'      => null,
                    'barang_id'       => $request->barang_id,
                    'jumlah_barang'   => $request->jumlah_barang,
                    'tanggal'         => $request->tanggal,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'jam_mulai'       => '00:00:00',
                    'jam_selesai'     => '00:00:00',
                    'keperluan'       => $request->keperluan,
                    'organisasi'      => $request->organisasi,
                    'status'          => $request->status,
                ]);

                $barang->decrement('stok', $request->jumlah_barang);
            }

            DB::commit();
            return redirect()->route('admin.dashboard')->with('success', 'Peminjaman berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function edit(int $id)
    {
        $d = Peminjaman::findOrFail($id);
        $ruanganList = Ruangan::where('status', 'tersedia')->orderBy('nama_ruangan')->get();
        $barangList  = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();

        return view('admin.edit', compact('d', 'ruanganList', 'barangList'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'tanggal'     => ['required', 'date'],
            'jam_mulai'   => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'keperluan'   => ['required', 'string'],
            'status'      => ['required', 'in:pending,disetujui,ditolak'],
        ]);

        $d = Peminjaman::findOrFail($id);

        DB::beginTransaction();
        try {
            $ruangan = $request->filled('ruangan_id') ? $request->ruangan_id : null;
            $barang  = $request->filled('barang_id') ? $request->barang_id : null;
            $jumlah  = (int) $request->jumlah_barang;

            if ($ruangan) {
                $bentrok = Peminjaman::where('ruangan_id', $ruangan)
                    ->where('tanggal', $request->tanggal)
                    ->where('id', '!=', $id)
                    ->whereIn('status', ['pending', 'disetujui'])
                    ->where(function ($q) use ($request) {
                        $q->where('jam_mulai', '<', $request->jam_selesai)
                          ->where('jam_selesai', '>', $request->jam_mulai);
                    })
                    ->lockForUpdate()->count();

                if ($bentrok > 0) {
                    throw new \Exception('Jadwal bentrok dengan peminjaman lain!');
                }
            }

            $d->update([
                'ruangan_id'      => $ruangan,
                'barang_id'       => $barang,
                'jumlah_barang'   => $barang ? $jumlah : 0,
                'tanggal'         => $request->tanggal,
                'tanggal_selesai' => $barang ? $request->tanggal_selesai : null,
                'jam_mulai'       => $request->jam_mulai,
                'jam_selesai'     => $request->jam_selesai,
                'keperluan'       => $request->keperluan,
                'status'          => $request->status,
            ]);

            DB::commit();
            return redirect()->route('admin.dashboard')->with('success', 'Data peminjaman berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}