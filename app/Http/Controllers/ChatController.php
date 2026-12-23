<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;

class ChatController extends Controller
{
    public function index()
    {
        $admin = User::where('role', 'admin')->first();
        return view('user.chat', compact('admin'));
    }
}