<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Class AuthController
 *
 * Controller untuk menangani proses autentikasi (Login dan Logout)
 * serta pengarahan tegas berdasarkan role pengguna (Admin, Petani, Pengantar, Pengepul).
 */
class AuthController extends Controller
{
    /**
     * Tampilkan form login.
     * Jika pengguna sudah login, langsung arahkan ke dashboard sesuai role masing-masing.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login berdasarkan username dan password.
     * Menggunakan verifikasi status aktif akun dan pencatatan sesi login yang aman.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        $user = \App\Models\User::where('username', $credentials['username'])->first();

        if ($user && !$user->is_active) {
            throw ValidationException::withMessages([
                'username' => ['Akun Anda telah dinonaktifkan. Silakan hubungi Administrator.'],
            ]);
        }

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return $this->redirectBasedOnRole(Auth::user());
        }

        throw ValidationException::withMessages([
            'username' => ['Username atau password yang Anda masukkan salah.'],
        ]);
    }

    /**
     * Proses logout pengguna.
     * Memastikan Auth::logout(), invalidasi sesi, dan regenerasi token CSRF dipanggil,
     * kemudian melakukan redirect ke halaman /login.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Helper redirect tegas berdasarkan role menggunakan match tanpa redirect()->intended().
     * Memastikan tidak ada sisa URL intended sebelumnya yang menyebabkan error 403 saat ganti akun.
     */
    protected function redirectBasedOnRole($user)
    {
        return match ($user->role) {
            'admin' => redirect('/admin/dashboard'),
            'petani' => redirect('/petani/dashboard'),
            'pengantar' => redirect('/pengantar/dashboard'),
            'pengepul' => redirect('/pengepul/dashboard'),
            default => (function() {
                Auth::logout();
                return redirect('/login')->withErrors(['username' => 'Role pengguna tidak dikenali.']);
            })(),
        };
    }
}


