<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari   = $request->query('dari', date('Y-m-01'));
        $sampai = $request->query('sampai', date('Y-m-t'));

        $data = Peminjaman::with(['user', 'ruangan', 'barang'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderByDesc('tanggal')
            ->get();

        $total     = $data->count();
        $disetujui = $data->where('status', 'disetujui')->count();
        $pending   = $data->where('status', 'pending')->count();
        $ditolak   = $data->where('status', 'ditolak')->count();

        return view('admin.laporan', compact('data', 'dari', 'sampai', 'total', 'disetujui', 'pending', 'ditolak'));
    }
public function exportPdf(Request $request)
{
    $dari   = $request->query('dari', date('Y-m-01'));
    $sampai = $request->query('sampai', date('Y-m-t'));

    $data = Peminjaman::with(['user', 'ruangan', 'barang'])
        ->whereBetween('tanggal', [$dari, $sampai])
        ->orderByDesc('tanggal')
        ->get();

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan_pdf', [
        'data' => $data,
        'dari' => $dari,
        'sampai' => $sampai,
    ]);

    return $pdf->download('laporan_peminjaman_' . date('Ymd') . '.pdf');
}
    public function export(Request $request)
    {
        $dari   = $request->query('dari', date('Y-m-01'));
        $sampai = $request->query('sampai', date('Y-m-t'));

        $data = Peminjaman::with(['user', 'ruangan', 'barang'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderByDesc('tanggal')
            ->get();

        $filename = 'laporan_peminjaman_' . date('Ymd') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($data) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Peminjam', 'Ruangan', 'Barang', 'Jumlah', 'Tanggal', 'Jam Mulai', 'Jam Selesai', 'Keperluan', 'Status']);
            foreach ($data as $d) {
                fputcsv($out, [
                    $d->id,
                    $d->user->nama ?? '-',
                    $d->ruangan->nama_ruangan ?? '-',
                    $d->barang->nama_barang ?? '-',
                    $d->jumlah_barang,
                    $d->tanggal,
                    $d->jam_mulai,
                    $d->jam_selesai,
                    $d->keperluan,
                    $d->status,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}