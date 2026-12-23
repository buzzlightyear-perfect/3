<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Periksa apakah session 'role' bernilai 'admin'.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('mahasiswa.index')
                ->with('error', 'Akses ditolak! Halaman ini hanya untuk Administrator.');
        }

        return $next($request);
    }
}
