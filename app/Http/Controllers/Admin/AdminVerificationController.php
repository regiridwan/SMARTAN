<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminVerificationController extends Controller
{
    /**
     * Tampilkan daftar user (petani, pengantar, pengepul) yang menunggu verifikasi admin.
     */
    public function index(Request $request)
    {
        $status = $request->get('status', 'pending'); // pending, verified, rejected, all

        $query = User::whereIn('role', ['petani', 'pengantar', 'pengepul']);

        if ($status === 'pending') {
            $query->where('is_verified', false);
        } elseif ($status === 'verified') {
            $query->where('is_verified', true);
        }

        $users = $query->latest()->paginate(15);

        return view('admin.verification.index', compact('users', 'status'));
    }

    /**
     * Setujui akun (APPROVE / is_verified = true).
     */
    public function approve(User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak dapat mengubah status akun admin.');
        }

        $user->update([
            'is_verified' => true,
            'is_active' => true,
        ]);

        return back()->with('success', "Akun {$user->name} ({$user->role}) berhasil disetujui (VERIFIED).");
    }

    /**
     * Tolak akun (REJECT / nonaktifkan atau beri catatan).
     */
    public function reject(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Tidak dapat mengubah status akun admin.');
        }

        $user->update([
            'is_verified' => false,
            'is_active' => false,
        ]);

        return back()->with('success', "Akun {$user->name} ({$user->role}) telah ditolak/dinonaktifkan.");
    }
}

