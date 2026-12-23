<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PinjamBarangController extends Controller
{
    public function create()
    {
        $barangList = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();
        return view('user.pinjam_barang', compact('barangList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id'        => ['required', 'exists:barang,id'],
            'jumlah_barang'    => ['required', 'integer', 'min:1'],
            'tanggal'          => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai'  => ['required', 'date', 'after_or_equal:tanggal'],
            'keperluan'        => ['required', 'string'],
            'surat'            => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ], [
            'surat.mimes' => 'Surat harus berupa PDF, JPG, atau PNG.',
            'surat.max'   => 'Ukuran surat maksimal 2MB.',
        ]);

        DB::beginTransaction();
        try {
            $barang = Barang::lockForUpdate()->findOrFail($request->barang_id);

            if ($request->jumlah_barang > $barang->stok) {
                throw new \Exception("Jumlah melebihi stok tersedia ({$barang->stok} unit)!");
            }

            // Simpan surat ke storage/app/public/surat
            $suratPath = $request->file('surat')->store('surat', 'public');

            Peminjaman::create([
                'user_id'          => Auth::id(),
                'ruangan_id'       => null,
                'barang_id'        => $request->barang_id,
                'jumlah_barang'    => $request->jumlah_barang,
                'tanggal'          => $request->tanggal,
                'tanggal_selesai'  => $request->tanggal_selesai,
                'jam_mulai'        => '00:00:00',
                'jam_selesai'      => '00:00:00',
                'keperluan'        => $request->keperluan,
                'surat'            => $suratPath,
                'status'           => 'pending',
            ]);

            $barang->decrement('stok', $request->jumlah_barang);

            DB::commit();
            return redirect()->route('user.riwayat')
                ->with('success', 'Permohonan berhasil dikirim! Menunggu ACC admin.');
        } catch (\Exception $e) {
            DB::rollback();

            // Hapus file jika transaksi gagal
            if (isset($suratPath) && Storage::disk('public')->exists($suratPath)) {
                Storage::disk('public')->delete($suratPath);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}