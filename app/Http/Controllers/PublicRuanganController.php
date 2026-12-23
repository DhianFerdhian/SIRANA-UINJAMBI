<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PublicRuanganController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->query('bulan', date('m'));
        $tahun = (int) $request->query('tahun', date('Y'));
        if ($bulan < 1)  { $bulan = 12; $tahun--; }
        if ($bulan > 12) { $bulan = 1;  $tahun++; }

        $firstDay    = mktime(0, 0, 0, $bulan, 1, $tahun);
        $daysInMonth = date('t', $firstDay);
        $startDay    = date('N', $firstDay);
        $bulanIndo   = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $ruanganList = Ruangan::where('status', 'tersedia')
            ->orderBy('urutan')->orderBy('nama_ruangan')->get();

        $jadwalPerRuangan = [];
        foreach ($ruanganList as $r) {
            $booked = Peminjaman::with('user')
                ->where('ruangan_id', $r->id)
                ->where('status', 'disetujui')
                ->whereMonth('tanggal', $bulan)
                ->whereYear('tanggal', $tahun)
                ->orderBy('tanggal')->orderBy('jam_mulai')
                ->get();

            $grouped = [];
            foreach ($booked as $p) {
                $grouped[$p->tanggal][] = $p;
            }
            $jadwalPerRuangan[$r->id] = ['info' => $r, 'booked' => $grouped];
        }

        $kalenderAktif = (int) $request->query('kalender', 0);

        return view('public.ruangan', compact(
            'ruanganList', 'jadwalPerRuangan', 'bulan', 'tahun',
            'daysInMonth', 'startDay', 'kalenderAktif', 'bulanIndo'
        ));
    }
}