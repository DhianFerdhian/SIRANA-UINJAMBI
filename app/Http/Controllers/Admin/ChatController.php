<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $adminId = Auth::id();

        $semuaPeminjam = User::where('role', 'peminjam')
            ->orderBy('nama')->get();

        $pernahChatIds = Chat::where('sender_id', $adminId)
            ->orWhere('receiver_id', $adminId)
            ->pluck('sender_id')
            ->merge(Chat::where('sender_id', $adminId)->pluck('receiver_id'))
            ->merge(Chat::where('receiver_id', $adminId)->pluck('sender_id'))
            ->unique()
            ->filter(fn($id) => $id != $adminId)
            ->values();

        $pernahChat = User::whereIn('id', $pernahChatIds)->orderBy('nama')->get();

        $userId = (int)$request->query('user_id', 0);
        $selectedUser = $userId > 0 ? User::find($userId) : null;

        return view('admin.chat', compact('semuaPeminjam', 'pernahChat', 'selectedUser', 'userId'));
    }
}