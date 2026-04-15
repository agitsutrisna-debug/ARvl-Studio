<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Jika user sudah login DAN role = admin → lanjut ke halaman
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Jika sudah login tapi bukan admin → tolak akses
        if (Auth::check()) {
            return redirect()->route('dashboard')->with('failed', 'Akses ditolak.');
        }

        // Jika belum login → arahkan ke login
        return redirect()->route('login')->with('failed', 'Silakan login terlebih dahulu.');
    }
}