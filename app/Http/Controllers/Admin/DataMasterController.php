<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use App\Models\Barang;
use Illuminate\Http\Request;

class DataMasterController extends Controller
{
    public function index(Request $request)
{
    $ruanganList = Ruangan::orderBy('urutan')->orderBy('nama_ruangan')->get();
    $barangList  = Barang::orderBy('nama_barang')->get();

    $editRuangan = null;
    if ($request->filled('edit_ruangan')) {
        $editRuangan = Ruangan::find((int)$request->query('edit_ruangan'));
    }

    $editBarang = null;
    if ($request->filled('edit_barang')) {
        $editBarang = Barang::find((int)$request->query('edit_barang'));
    }

    return view('admin.data_master', compact('ruanganList', 'barangList', 'editRuangan', 'editBarang'));
}
    // ================= RUANGAN =================
    public function storeRuangan(Request $request)
    {
        $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:100'],
            'kapasitas' => ['nullable', 'integer', 'min:1'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:tersedia,maintenance'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'khusus_pejabat' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('ruangan', 'public');
        }

        Ruangan::create([
            'nama_ruangan' => $request->nama_ruangan,
            'kapasitas' => $request->kapasitas,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
            'foto' => $foto,
            'khusus_pejabat' => $request->boolean('khusus_pejabat'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.data_master')->with('success', 'Ruangan berhasil ditambahkan.');
    }

    public function updateRuangan(Request $request, $id)
    {
        $request->validate([
            'nama_ruangan' => ['required', 'string', 'max:100'],
            'kapasitas' => ['nullable', 'integer', 'min:1'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'status' => ['required', 'in:tersedia,maintenance'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'khusus_pejabat' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $r = Ruangan::findOrFail($id);
        $foto = $r->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('ruangan', 'public');
        }

        $r->update([
            'nama_ruangan' => $request->nama_ruangan,
            'kapasitas' => $request->kapasitas,
            'lokasi' => $request->lokasi,
            'status' => $request->status,
            'foto' => $foto,
            'khusus_pejabat' => $request->boolean('khusus_pejabat'),
            'urutan' => $request->urutan ?? 0,
        ]);

        return redirect()->route('admin.data_master')->with('success', 'Ruangan berhasil diperbarui.');
    }

    public function deleteRuangan($id)
    {
        $r = Ruangan::withCount('peminjaman')->findOrFail($id);
        if ($r->peminjaman_count > 0) {
            return redirect()->route('admin.data_master')->with('error', 'Ruangan tidak bisa dihapus karena masih dipakai.');
        }
        $r->delete();
        return redirect()->route('admin.data_master')->with('success', 'Ruangan berhasil dihapus.');
    }

    public function toggleRuangan($id)
    {
        $r = Ruangan::findOrFail($id);
        $r->status = $r->status === 'tersedia' ? 'maintenance' : 'tersedia';
        $r->save();
        return redirect()->route('admin.data_master')->with('success', 'Status ruangan diubah.');
    }

    // ================= BARANG =================
    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('barang', 'public');
        }

        Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'keterangan' => $request->keterangan,
            'foto' => $foto,
        ]);

        return redirect()->route('admin.data_master')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function updateBarang(Request $request, $id)
    {
        $request->validate([
            'nama_barang' => ['required', 'string', 'max:100'],
            'stok' => ['required', 'integer', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $b = Barang::findOrFail($id);
        $foto = $b->foto;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('barang', 'public');
        }

        $b->update([
            'nama_barang' => $request->nama_barang,
            'stok' => $request->stok,
            'keterangan' => $request->keterangan,
            'foto' => $foto,
        ]);

        return redirect()->route('admin.data_master')->with('success', 'Barang berhasil diperbarui.');
    }

    public function deleteBarang($id)
    {
        $b = Barang::findOrFail($id);
        $b->delete();
        return redirect()->route('admin.data_master')->with('success', 'Barang berhasil dihapus.');
    }
}