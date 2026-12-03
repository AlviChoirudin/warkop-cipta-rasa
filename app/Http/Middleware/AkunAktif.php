<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Sesi pegawai yang dinonaktifkan langsung diakhiri. */
class AkunAktif
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user()->aktif) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['username' => 'Akun ini sudah dinonaktifkan pemilik.']);
        }

        return $next($request);
    }
}
