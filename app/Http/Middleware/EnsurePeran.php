<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Membatasi halaman berdasarkan peran akun (Mahasiswa / Penjual).
 * Pemakaian di route: EnsurePeran::class . ':Mahasiswa'
 */
class EnsurePeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        if (Auth::user()?->peran !== $peran) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}
