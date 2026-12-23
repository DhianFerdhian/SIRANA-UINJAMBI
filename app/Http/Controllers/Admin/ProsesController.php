<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\DB;

class ProsesController extends Controller
{
    public function acc($id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->update(['status' => 'disetujui']);
        return redirect()->route('admin.dashboard')->with('success', 'Peminjaman disetujui.');
    }

    public function tolak($id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->update(['status' => 'ditolak']);
        return redirect()->route('admin.dashboard')->with('success', 'Peminjaman ditolak.');
    }

    public function hapus($id)
    {
        $p = Peminjaman::findOrFail($id);
        $p->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Data peminjaman dihapus.');
    }

    public function kembali($id)
    {
        $p = Peminjaman::with('barang')->findOrFail($id);

        if ($p->barang_id && ($p->status_pengembalian ?? 'belum') === 'belum') {
            DB::beginTransaction();
            try {
                Barang::where('id', $p->barang_id)->increment('stok', $p->jumlah_barang);
                $p->update(['status_pengembalian' => 'sudah']);
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return back()->with('error', 'Gagal menandai pengembalian.');
            }
        }

        return redirect()->route('admin.dashboard')->with('success', 'Barang ditandai sudah dikembalikan dan stok bertambah.');
    }
}