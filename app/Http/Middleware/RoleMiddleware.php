<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        if (!in_array($user->role, $roles)) {
            abort(403, 'Akses ditolak');
        }

        if ($user->role === 'peminjam' && $user->status !== 'aktif') {
            auth()->logout();
            return redirect()->route('login')->withErrors([
                'login' => $user->status === 'pending'
                    ? 'Akun Anda belum di-ACC oleh Admin.'
                    : 'Akun Anda telah dinonaktifkan oleh Admin.',
            ]);
        }

        return $next($request);
    }
}