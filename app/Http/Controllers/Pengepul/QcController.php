<?php

namespace App\Http\Controllers\Pengepul;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Dispute;
use App\Services\ShrinkageService;
use App\Services\EscrowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QcController extends Controller
{
    protected ShrinkageService $shrinkageService;
    protected EscrowService $escrowService;

    public function __construct(ShrinkageService $shrinkageService, EscrowService $escrowService)
    {
        $this->shrinkageService = $shrinkageService;
        $this->escrowService = $escrowService;
    }

    /**
     * Tampilkan daftar order yang sudah sampai (ARRIVED) untuk QC penerimaan oleh Pengepul.
     */
    public function index()
    {
        $buyerId = auth()->id();
        $orders = Order::where('buyer_id', $buyerId)
            ->whereHas('shipment', function ($q) {
                $q->where('status', 'ARRIVED');
            })
            ->with(['shipment.bags', 'items.harvestStock.commodity'])
            ->latest()
            ->get();

        return view('pengepul.qc.index', compact('orders'));
    }

    /**
     * Proses Receiving V2 & QC: input berat akhir, kondisi, dan evaluasi Shrinkage + Escrow.
     */
    public function store(Request $request, Order $order)
    {
        $request->validate([
            'bags' => 'required|array',
            'bags.*.bag_id' => 'required|exists:shipment_bags,id',
            'bags.*.weight_buyer_kg' => 'required|numeric|min:0.1',
            'bags.*.condition' => 'required|in:GOOD,DAMAGED,REJECTED',
        ]);

        DB::transaction(function () use ($request, $order) {
            $eval = $this->shrinkageService->evaluateReceiving($order, $request->bags);

            $shipment = $order->shipment;
            $farmerId = $order->items()->first()?->harvestStock?->farmer?->user_id;
            $driverId = $shipment->driver_id;

            if ($eval['is_disputed']) {
                // Ubah status ke DISPUTED, tahan escrow, buat tiket sengketa
                $order->update(['status' => 'DISPUTED']);
                $shipment->update(['status' => 'DISPUTED']);

                Dispute::create([
                    'id' => (string) Str::uuid(),
                    'order_id' => $order->id,
                    'opened_by' => auth()->id(),
                    'reason' => $eval['dispute_reason'],
                    'status' => 'PENDING',
                ]);
            } else {
                // Lanjut COMPLETED, cairkan escrow ke petani & pengantar
                $order->update(['status' => 'COMPLETED']);
                $shipment->update(['status' => 'COMPLETED']);

                $goodsAmount = $order->items()->sum('subtotal');
                $shippingFee = $order->shipping_fee;

                $this->escrowService->releaseEscrow($order, $goodsAmount, $shippingFee, $farmerId, $driverId);
            }
        });

        return redirect()->route('pengepul.qc.index')->with('success', 'QC & Receiving berhasil diproses.');
    }
}

