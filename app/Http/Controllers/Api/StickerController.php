<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatStiker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

class StickerController extends Controller
{
    // GET /api/chat/stiker
    public function index(): JsonResponse
    {
        $data = ChatStiker::where('user_id', Auth::id())
            ->orderByDesc('id')
            ->limit(50)
            ->get()
            ->map(fn($s) => [
                'id' => $s->id,
                'file' => $s->nama_file,
            ]);

        return response()->json($data);
    }

    // POST /api/chat/stiker
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $file = $request->file('image');
        $nama = 'stiker_' . time() . '_' . rand(100, 999) . '.png';

        // Buat stiker 200x200 PNG
        $img = Image::read($file)->cover(200, 200);
        Storage::disk('public')->put('chat/stiker/' . $nama, $img->toPng());

        ChatStiker::create([
            'user_id' => Auth::id(),
            'nama_file' => $nama,
        ]);

        return response()->json(['status' => 'success', 'stiker' => $nama]);
    }

    // POST /api/chat/stiker/hapus
    public function destroy(Request $request): JsonResponse
    {
        $id = (int)$request->input('id', 0);
        $s = ChatStiker::where('id', $id)->where('user_id', Auth::id())->first();

        if (!$s) {
            return response()->json(['status' => 'error', 'message' => 'Stiker tidak ditemukan']);
        }

        Storage::disk('public')->delete('chat/stiker/' . $s->nama_file);
        $s->delete();

        return response()->json(['status' => 'success']);
    }
}