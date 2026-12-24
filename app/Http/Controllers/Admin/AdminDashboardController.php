<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan panel Dashboard Master Admin SMARTAN lengkap dengan statistik real-time,
     * daftar verifikasi akun, monitoring transaksi, dan pusat sengketa (disputes).
     */
    public function index(Request $request)
    {
        $tab = $request->get('tab', 'overview'); // overview, verifications, monitoring, disputes

        $pendingPetani = User::where('role', 'petani')->where('is_verified', false)->count();
        $pendingPengantar = User::where('role', 'pengantar')->where('is_verified', false)->count();
        $pendingPengepul = User::where('role', 'pengepul')->where('is_verified', false)->count();

        $totalPetani = User::where('role', 'petani')->count();
        $totalPengantar = User::where('role', 'pengantar')->count();
        $totalPengepul = User::where('role', 'pengepul')->count();

        $pendingUsersCount = $pendingPetani + $pendingPengantar + $pendingPengepul;
        $verifiedUsersCount = ($totalPetani + $totalPengantar + $totalPengepul) - $pendingUsersCount;

        $escrowAmount = Order::where('status', 'PENDING')->sum('escrow_amount');
        $pendingDisputes = Dispute::where('status', 'PENDING')->count();

        // Statistik Real-time (mendukung key lama & key dashboard baru)
        $stats = [
            'total_petani' => $totalPetani,
            'pending_petani' => $pendingPetani,
            'total_pengantar' => $totalPengantar,
            'pending_pengantar' => $pendingPengantar,
            'total_pengepul' => $totalPengepul,
            'pending_pengepul' => $pendingPengepul,
            'pending_users' => $pendingUsersCount,
            'verified_users' => $verifiedUsersCount,
            'total_orders' => Order::count(),
            'active_orders' => Order::whereNotIn('status', ['COMPLETED', 'REFUNDED', 'DISPUTED'])->count(),
            'escrow_amount' => $escrowAmount,
            'escrow_total' => $escrowAmount,
            'pending_disputes' => $pendingDisputes,
            'open_disputes' => $pendingDisputes,
        ];

        // Data untuk Tab Verifikasi Akun
        $verificationStatus = $request->get('verification_status', 'pending');
        $verifQuery = User::whereIn('role', ['petani', 'pengantar', 'pengepul']);
        if ($verificationStatus === 'pending') {
            $verifQuery->where('is_verified', false);
        } elseif ($verificationStatus === 'verified') {
            $verifQuery->where('is_verified', true);
        }
        $users = $verifQuery->latest()->get();

        // Data ringkas untuk Overview (dashboard.blade.php)
        $pendingUsers = User::whereIn('role', ['petani', 'pengantar', 'pengepul'])
            ->where('is_verified', false)
            ->latest()
            ->take(5)
            ->get();

        // Data untuk Tab Monitoring Transaksi
        $orders = Order::with(['buyer', 'items.harvestStock.commodity', 'shipment.driver'])->latest()->get();
        $recentOrders = $orders->take(5);

        // Data untuk Tab Pusat Sengketa (Disputes)
        $disputes = Dispute::with(['order.buyer', 'order.items.harvestStock.commodity', 'opener'])->latest()->get();

        return view('admin.dashboard', compact(
            'tab',
            'stats',
            'users',
            'pendingUsers',
            'verificationStatus',
            'orders',
            'recentOrders',
            'disputes'
        ));
    }
}