<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Barang;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with(['ruangan', 'barang'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('user.riwayat', compact('data'));
    }

    public function batal(int $id)
    {
        $uid = Auth::id();
        $p = Peminjaman::where('id', $id)->where('user_id', $uid)->where('status', 'pending')->first();

        if ($p) {
            DB::beginTransaction();
            try {
                if ($p->barang_id && $p->jumlah_barang > 0) {
                    Barang::where('id', $p->barang_id)->increment('stok', $p->jumlah_barang);
                }
                $p->delete();
                DB::commit();
            } catch (\Exception $e) {
                DB::rollback();
                return redirect()->route('user.riwayat')->with('error', 'Gagal membatalkan peminjaman.');
            }
        }

        return redirect()->route('user.riwayat')->with('success', 'Peminjaman berhasil dibatalkan.');
    }
}