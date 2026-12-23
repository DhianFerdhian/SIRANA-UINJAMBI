<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ChatController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $uid = Auth::id();
        $role = Auth::user()->role;
        $targetId = (int) $request->query('target_id', 0);

        if ($role !== 'admin') {
            $admin = User::where('role', 'admin')->first();
            $targetId = $admin ? $admin->id : 0;
        }

        $q = Chat::where(function ($q) use ($uid, $targetId) {
                $q->where('sender_id', $uid)->where('receiver_id', $targetId);
            })
            ->orWhere(function ($q) use ($uid, $targetId) {
                $q->where('sender_id', $targetId)->where('receiver_id', $uid);
            })
            ->orderBy('created_at')
            ->get();

        Chat::where('receiver_id', $uid)->where('sender_id', $targetId)->update(['is_read' => 1]);

        $data = $q->map(function ($row) use ($uid) {
            $dihapus = (bool) $row->dihapus;
            $file = null;
            if (!$dihapus && $row->file) {
                $file = [
                    'name' => basename($row->file),
                    'type' => $row->file_type ?? 'dokumen',
                ];
            }
            return [
                'id' => $row->id,
                'sender_id' => $row->sender_id,
                'pesan' => $dihapus ? 'Pesan dihapus' : e($row->pesan ?? ''),
                'file' => $file,
                'waktu' => $row->created_at->format('H:i'),
                'is_me' => ($row->sender_id == $uid),
                'dihapus' => $dihapus,
            ];
        });

        return response()->json($data);
    }

    public function store(Request $request): JsonResponse
    {
        $uid = Auth::id();
        $role = Auth::user()->role;
        $pesan = $request->input('pesan', '');
        $targetId = (int) $request->input('target_id', 0);

        if ($role !== 'admin' && $targetId === 0) {
            $admin = User::where('role', 'admin')->first();
            $targetId = $admin ? $admin->id : 0;
        }

        $fileName = null;
        $fileType = null;

        $file = $request->file('file') ?? $request->file('audio');
        if ($file && $file->isValid()) {
            $ext = strtolower($file->getClientOriginalExtension());
            $allowed = ['jpg','jpeg','png','gif','webp','mp4','mov','avi','pdf','doc','docx','xls','xlsx','ppt','pptx','zip','rar','webm','mp3','wav'];
            if (in_array($ext, $allowed)) {
                $fileName = time() . '_' . basename($file->getClientOriginalName());
                $file->storeAs('chat/berkas', $fileName, 'public');
                $mime = $file->getMimeType();
                if (str_starts_with($mime, 'image/')) $fileType = 'gambar';
                elseif (str_starts_with($mime, 'video/')) $fileType = 'video';
                elseif (str_starts_with($mime, 'audio/')) $fileType = 'audio';
                else $fileType = 'dokumen';
            } else {
                return response()->json(['status' => 'error', 'message' => 'Tipe file tidak diizinkan']);
            }
        }

        if ($request->filled('stiker')) {
            $fileName = basename($request->stiker);
            $fileType = 'stiker';
        }

        if (empty($pesan) && !$fileName) {
            return response()->json(['status' => 'error', 'message' => 'Pesan kosong']);
        }

        Chat::create([
            'sender_id' => $uid,
            'receiver_id' => $targetId,
            'admin_id' => $role === 'admin' ? $uid : null,
            'pesan' => $pesan,
            'file' => $fileName,
            'file_type' => $fileType,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function destroyMessage(Request $request): JsonResponse
    {
        $uid = Auth::id();
        $id = (int) $request->input('message_id', 0);

        $row = Chat::find($id);
        if (!$row) {
            return response()->json(['status' => 'error', 'message' => 'Pesan tidak ditemukan']);
        }
        if ($row->sender_id != $uid) {
            return response()->json(['status' => 'error', 'message' => 'Anda tidak berhak menghapus pesan ini']);
        }

        $row->update(['dihapus' => 1]);
        return response()->json(['status' => 'success']);
    }

    public function destroyAllForUser(Request $request): JsonResponse
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['status' => 'error', 'message' => 'Tidak diizinkan']);
        }
        $idUser = (int) $request->input('user_id', 0);
        if ($idUser <= 0) {
            return response()->json(['status' => 'error', 'message' => 'ID user tidak valid']);
        }
        Chat::where('sender_id', $idUser)->orWhere('receiver_id', $idUser)->delete();
        return response()->json(['status' => 'success']);
    }

    /**
     * Unduh / preview file chat.
     * - Tanpa ?inline=1 -> paksa unduh (download)
     * - Dengan ?inline=1 -> tampilkan di browser (inline, untuk preview PDF/gambar)
     */
    public function download(Request $request, int $id): BinaryFileResponse|JsonResponse|\Symfony\Component\HttpFoundation\StreamedResponse
    {
        $row = Chat::findOrFail($id);
        if (!$row->file) {
            return response()->json(['status' => 'error', 'message' => 'File tidak ada'], 404);
        }

        $path = ($row->file_type === 'stiker')
            ? 'chat/stiker/' . basename($row->file)
            : 'chat/berkas/' . basename($row->file);

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('public');

        if (!$disk->exists($path)) {
            return response()->json(['status' => 'error', 'message' => 'File tidak ditemukan'], 404);
        }

        $fullPath = $disk->path($path);
        $namaAsli = basename($row->file);

        if ($request->query('inline') == 1) {
            // Tampilkan di browser (inline) — untuk PDF & gambar
            return response()->file($fullPath, [
                'Content-Disposition' => 'inline; filename="' . $namaAsli . '"',
            ]);
        }

        return response()->download($fullPath, $namaAsli);
    }

    public function notifCount(): JsonResponse
    {
        $uid = Auth::id();
        $role = Auth::user()->role ?? 'peminjam';

        $chatCount = Chat::where('receiver_id', $uid)
            ->where('is_read', 0)
            ->count();

        $peminjamanCount = 0;
        if ($role === 'admin') {
            $peminjamanCount = Peminjaman::where('status', 'pending')->count();
        }

        return response()->json([
            'chat_count'       => $chatCount,
            'peminjaman_count' => $peminjamanCount,
            'total'            => $chatCount + $peminjamanCount,
        ]);
    }
}