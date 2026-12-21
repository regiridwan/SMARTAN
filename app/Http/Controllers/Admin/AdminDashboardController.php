<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Dispute;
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

        // Statistik Real-time
        $stats = [
            'total_petani' => User::where('role', 'petani')->count(),
            'pending_petani' => User::where('role', 'petani')->where('is_verified', false)->count(),
            'total_pengantar' => User::where('role', 'pengantar')->count(),
            'pending_pengantar' => User::where('role', 'pengantar')->where('is_verified', false)->count(),
            'total_pengepul' => User::where('role', 'pengepul')->count(),
            'pending_pengepul' => User::where('role', 'pengepul')->where('is_verified', false)->count(),
            'total_orders' => Order::count(),
            'active_orders' => Order::whereNotIn('status', ['COMPLETED', 'REFUNDED', 'DISPUTED'])->count(),
            'escrow_amount' => Order::where('status', 'PENDING')->sum('escrow_amount'),
            'pending_disputes' => Dispute::where('status', 'PENDING')->count(),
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

        // Data untuk Tab Monitoring Transaksi
        $orders = Order::with(['buyer', 'items.harvestStock.commodity', 'shipment.driver'])->latest()->get();

        // Data untuk Tab Pusat Sengketa (Disputes)
        $disputess = Dispute::with(['order.buyer', 'order.items.harvestStock.commodity', 'opener'])->latest()->get();

        return view('admin.dashboard', compact(
            'tab',
            'stats',
            'users',
            'verificationStatus',
            'orders',
            'disputess'
        ));
    }
}

