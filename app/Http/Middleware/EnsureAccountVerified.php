<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountVerified
{
    /**
     * Handle an incoming request.
     * Memastikan bahwa aktor (petani, pengantar, pengepul) telah disetujui (is_verified = true)
     * oleh Master Admin sebelum dapat mengakses fitur transaksi atau operasional.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Jika user belum login, biarkan auth middleware yang menangani
        if (!$user) {
            return redirect()->route('login');
        }

        // Admin selalu diizinkan lewat
        if ($user->role === 'admin') {
            return $next($request);
        }

        // Cek status verifikasi untuk petani, pengantar, dan pengepul
        if (in_array($user->role, ['petani', 'pengantar', 'pengepul']) && !$user->is_verified) {
            // Jika request mengharapkan JSON (API/AJAX), kembalikan response JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda belum disetujui oleh Master Admin (PENDING_APPROVAL). Silakan tunggu verifikasi.',
                    'status' => 'PENDING_APPROVAL'
                ], 403);
            }

            // Jika request web biasa, arahkan ke halaman tunggu verifikasi
            return response()->view('auth.pending-approval', [
                'user' => $user
            ], 403);
        }

        return $next($request);
    }
}
