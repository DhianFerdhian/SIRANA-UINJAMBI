<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use App\Models\Barang;
use App\Models\Peminjaman;

class HomeController extends Controller
{
    public function index()
    {
        $totalRuangan = Ruangan::where('status', 'tersedia')->count();
        $totalBarang  = Barang::where('stok', '>', 0)->count();
        $totalPinjam  = Peminjaman::where('status', 'disetujui')->count();

        return view('public.index', compact('totalRuangan', 'totalBarang', 'totalPinjam'));
    }
}