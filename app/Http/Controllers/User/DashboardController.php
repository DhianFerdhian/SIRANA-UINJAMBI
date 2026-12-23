<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $uid = Auth::id();

        $total     = Peminjaman::where('user_id', $uid)->count();
        $pending   = Peminjaman::where('user_id', $uid)->where('status', 'pending')->count();
        $disetujui = Peminjaman::where('user_id', $uid)->where('status', 'disetujui')->count();

        $jadwal = Peminjaman::with('ruangan')
            ->where('tanggal', '>=', date('Y-m-d'))
            ->where('status', 'disetujui')
            ->orderBy('tanggal')->limit(5)->get();

        return view('user.dashboard', compact('total', 'pending', 'disetujui', 'jadwal'));
    }
}