<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PublicBarangController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int)$request->query('bulan', date('m'));
        $tahun = (int)$request->query('tahun', date('Y'));
        if ($bulan < 1)  { $bulan = 12; $tahun--; }
        if ($bulan > 12) { $bulan = 1;  $tahun++; }

        $firstDay    = mktime(0, 0, 0, $bulan, 1, $tahun);
        $daysInMonth = date('t', $firstDay);
        $startDay    = date('N', $firstDay);
        $bulanIndo   = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $awalBulan  = sprintf("%04d-%02d-01", $tahun, $bulan);
        $akhirBulan = sprintf("%04d-%02d-%02d", $tahun, $bulan, $daysInMonth);

        $barangList = Barang::orderBy('nama_barang')->get();

        $jadwalPerBarang = [];
        foreach ($barangList as $b) {
            $booked = Peminjaman::with('user')
                ->where('barang_id', $b->id)
                ->where('status', 'disetujui')
                ->where('tanggal', '<=', $akhirBulan)
                ->whereRaw("COALESCE(tanggal_selesai, tanggal) >= ?", [$awalBulan])
                ->get();

            $grouped = [];
            foreach ($booked as $p) {
                $start = $p->tanggal;
                $end = $p->tanggal_selesai ?: $start;
                $cur = $start;
                while ($cur <= $end) {
                    $grouped[$cur][] = $p;
                    $cur = date('Y-m-d', strtotime($cur . ' +1 day'));
                }
            }
            $jadwalPerBarang[$b->id] = ['info' => $b, 'booked' => $grouped];
        }

        $kalenderAktif = (int)$request->query('kalender', 0);

        return view('public.barang', compact(
            'barangList', 'jadwalPerBarang', 'bulan', 'tahun',
            'daysInMonth', 'startDay', 'kalenderAktif', 'bulanIndo'
        ));
    }
}