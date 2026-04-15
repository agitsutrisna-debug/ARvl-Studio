<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user login dan role = user → lanjut
        if (Auth::check() && Auth::user()->role === 'user') {
            return $next($request);
        }

        // Jika login tapi bukan user (misalnya admin) → redirect ke dashboard admin
        if (Auth::check()) {
            return redirect()->route('admin.dashboard')->with('failed', 'Akses ditolak.');
        }

        // Jika belum login → arahkan ke halaman login
        return redirect()->route('login')->with('failed', 'Silakan login terlebih dahulu.');
    }
}