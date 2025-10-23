<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * Middleware ini memastikan hanya pengguna dengan role 'admin' yang bisa mengakses route tertentu.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Pastikan pengguna sudah login dan memiliki peran admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, kembalikan respon error
        return response()->json([
            'message' => 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.'
        ], 403);
    }
}
