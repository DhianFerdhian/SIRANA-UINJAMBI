<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class KelolaUserController extends Controller
{
    public function index(Request $request)
    {
        $pending  = User::where('status', 'pending')->where('role', 'peminjam')->orderByDesc('created_at')->get();
        $aktif    = User::where('status', 'aktif')->where('role', 'peminjam')->orderByDesc('created_at')->get();
        $nonaktif = User::where('status', 'nonaktif')->where('role', 'peminjam')->orderByDesc('created_at')->get();

        $editData = null;
        if ($request->filled('edit')) {
            $editData = User::find((int)$request->query('edit'));
        }

        return view('admin.kelola_user', compact('pending', 'aktif', 'nonaktif', 'editData'));
    }

    public function acc(int $id)
    {
        User::where('id', $id)->update(['status' => 'aktif']);
        return redirect()->route('admin.kelola_user')->with('success', 'Pengguna berhasil di-ACC.');
    }

    public function toggle(int $id)
    {
        $u = User::findOrFail($id);
        $u->status = $u->status === 'aktif' ? 'nonaktif' : 'aktif';
        $u->save();
        return redirect()->route('admin.kelola_user')->with('success', 'Status pengguna diubah.');
    }

    public function hapus(int $id)
    {
        $u = User::findOrFail($id);
        $u->delete();
        return redirect()->route('admin.kelola_user')->with('success', 'Akun pengguna dihapus.');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'nim' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'organisasi' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,aktif,nonaktif'],
            'kategori_peminjam' => ['required', 'in:mahasiswa,pejabat'],
            'password' => ['nullable', 'string', 'min:5'],
        ]);

        $u = User::findOrFail($id);
        $data = [
            'nama' => $request->nama,
            'username' => $request->username,
            'email' => $request->email,
            'nim' => $request->nim,
            'no_hp' => $request->no_hp,
            'organisasi' => $request->organisasi,
            'alamat' => $request->alamat,
            'status' => $request->status,
            'kategori_peminjam' => $request->kategori_peminjam,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $u->update($data);

        return redirect()->route('admin.kelola_user')->with('success', 'Data pengguna berhasil diperbarui.');
    }
}