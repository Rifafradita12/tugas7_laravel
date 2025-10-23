<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * Middleware ini memastikan hanya pengguna dengan role 'customer' 
     * yang bisa mengakses route tertentu.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah user sudah login dan memiliki role customer
        if (auth()->check() && auth()->user()->role === 'customer') {
            return $next($request);
        }

        // Jika bukan customer, kirim respon JSON dengan status 403 (Forbidden)
        return response()->json([
            'message' => 'Akses ditolak. Hanya customer yang dapat mengakses halaman ini.'
        ], 403);
    }
}
