<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ruangan;
use App\Models\Barang;

class DataAwalSeeder extends Seeder
{
    public function run(): void
    {
        $ruangan = [
            ['nama_ruangan' => 'Auditorium', 'kapasitas' => 500, 'lokasi' => 'Gedung A', 'status' => 'tersedia', 'urutan' => 1],
            ['nama_ruangan' => 'Amphiteater', 'kapasitas' => 200, 'lokasi' => 'Gedung B', 'status' => 'tersedia', 'urutan' => 2],
            ['nama_ruangan' => 'Masjid Kampus', 'kapasitas' => 1000, 'lokasi' => 'Area Masjid', 'status' => 'tersedia', 'urutan' => 3],
            ['nama_ruangan' => 'Ruang Rapat AUPKK', 'kapasitas' => 30, 'lokasi' => 'Gedung Rektorat', 'status' => 'tersedia', 'urutan' => 4],
        ];
        foreach ($ruangan as $r) {
            Ruangan::updateOrCreate(['nama_ruangan' => $r['nama_ruangan']], $r);
        }

        $barang = [
            ['nama_barang' => 'Sound System', 'stok' => 5, 'keterangan' => 'Sound system portable'],
            ['nama_barang' => 'Infocus', 'stok' => 8, 'keterangan' => 'Proyektor 3000 lumens'],
            ['nama_barang' => 'Kursi Tambahan', 'stok' => 50, 'keterangan' => 'Kursi lipat'],
            ['nama_barang' => 'Tenda', 'stok' => 10, 'keterangan' => 'Tenda kegiatan'],
        ];
        foreach ($barang as $b) {
            Barang::updateOrCreate(['nama_barang' => $b['nama_barang']], $b);
        }
    }
}