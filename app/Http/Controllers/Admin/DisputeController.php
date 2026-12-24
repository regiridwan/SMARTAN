<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Services\EscrowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisputeController extends Controller
{
    protected EscrowService $escrowService;

    public function __construct(EscrowService $escrowService)
    {
        $this->escrowService = $escrowService;
    }

    /**
     * Tampilkan daftar sengketa (disputes) untuk diputuskan Master Admin.
     */
    public function index()
    {
        $disputes = Dispute::with(['order.buyer.buyerProfile', 'order.items.harvestStock.farmer.farmerProfile', 'opener'])->latest()->get();
        return view('admin.disputes.index', compact('disputes'));
    }

    /**
     * Keputusan Admin: RESOLVED_REFUND (kembalikan dana ke pengepul) atau RESOLVED_RELEASE (cairkan ke petani/kurir).
     */
    public function resolve(Request $request, Dispute $dispute)
    {
        $request->validate([
            'decision' => 'required|in:refund,release',
            'admin_notes' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($request, $dispute) {
            $order = $dispute->order;
            $farmerId = $order->items()->first()?->harvestStock?->farmer?->user_id;
            $driverId = $order->shipment?->driver_id;
            $goodsAmount = $order->items()->sum('subtotal');
            $shippingFee = $order->shipping_fee;

            if ($request->decision === 'refund') {
                $this->escrowService->refundEscrow($order, $order->escrow_amount, 'Keputusan Admin (Dispute Resolved): ' . $request->admin_notes);
                $order->update(['status' => 'REFUNDED']);
            } else {
                $this->escrowService->releaseEscrow($order, $goodsAmount, $shippingFee, $farmerId, $driverId);
                $order->update(['status' => 'COMPLETED']);
            }

            $dispute->update([
                'status' => 'RESOLVED',
                'resolution_notes' => $request->admin_notes,
            ]);
        });

        return back()->with('success', 'Sengketa berhasil diputuskan oleh Master Admin.');
    }
}

