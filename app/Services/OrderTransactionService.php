<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\HarvestStock;
use App\Models\Shipment;
use App\Models\ShipmentBag;
use App\Models\ShipmentLog;
use App\Models\Dispute;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderTransactionService
{
    protected EscrowService $escrowService;
    protected ShrinkageService $shrinkageService;

    public function __construct(EscrowService $escrowService, ShrinkageService $shrinkageService)
    {
        $this->escrowService = $escrowService;
        $this->shrinkageService = $shrinkageService;
    }

    public function checkout(string $buyerId, string $harvestStockId, float $qtyKg, float $shippingFee, ?string $shippingAddress = null, ?string $notes = null): Order
    {
        return DB::transaction(function () use ($buyerId, $harvestStockId, $qtyKg, $shippingFee, $shippingAddress, $notes) {
            $stock = HarvestStock::where('id', $harvestStockId)->lockForUpdate()->first();
            if (!$stock || $stock->available_qty_kg < $qtyKg || $stock->status !== 'available' || $stock->approval_status !== 'approved') {
                throw ValidationException::withMessages(['qty_kg' => ['Stok tidak mencukupi atau belum disetujui Admin.']]);
            }

            $pricePerKg = $stock->priceTiers()->where('min_qty_kg', '<=', $qtyKg)->orderBy('min_qty_kg', 'desc')->value('price_per_kg')
                ?? $stock->priceTiers()->orderBy('min_qty_kg', 'asc')->value('price_per_kg') ?? 10000;

            $goodsAmount = $qtyKg * $pricePerKg;
            $totalAmount = $goodsAmount + $shippingFee;

            $stock->available_qty_kg -= $qtyKg;
            if ($stock->available_qty_kg <= 0) {
                $stock->status = 'sold';
            }
            $stock->save();

            $order = Order::create([
                'id' => (string) Str::uuid(),
                'buyer_id' => $buyerId,
                'total_amount' => $totalAmount,
                'escrow_amount' => $totalAmount,
                'shipping_fee' => $shippingFee,
                'status' => 'PENDING',
                'shipping_address' => $shippingAddress ?? 'Alamat Pengepul',
                'notes' => $notes,
            ]);

            OrderItem::create([
                'id' => (string) Str::uuid(),
                'order_id' => $order->id,
                'harvest_stock_id' => $stock->id,
                'qty_kg' => $qtyKg,
                'price_per_kg' => $pricePerKg,
                'subtotal' => $goodsAmount,
            ]);

            $this->escrowService->lockEscrowForOrder($order, $totalAmount);
            return $order;
        });
    }

    public function respondOrder(Order $order, string $action): void
    {
        DB::transaction(function () use ($order, $action) {
            if ($action === 'accept') {
                $order->update(['status' => 'CONFIRMED']);
            } elseif ($action === 'reject') {
                $item = $order->items()->first();
                if ($item) {
                    $stock = HarvestStock::lockForUpdate()->find($item->harvest_stock_id);
                    if ($stock) {
                        $stock->total_qty_kg += $item->qty_kg;
                        $stock->save();
                    }
                }
                $order->update(['status' => 'CANCELLED']);
                $this->escrowService->refundEscrow($order, $order->escrow_amount, 'Order ditolak Petani');
            }
        });
    }

    public function requestPickup(Order $order, array $bagsData): Shipment
    {
        return DB::transaction(function () use ($order, $bagsData) {
            $shipment = Shipment::create([
                'id' => (string) Str::uuid(),
                'order_id' => $order->id,
                'driver_id' => null,
                'status' => 'REQUESTED_PICKUP',
            ]);

            $orderItem = $order->items()->first();
            $orderItemId = $orderItem?->id;

            foreach ($bagsData as $i => $bagKg) {
                $qrToken = 'BAG-' . strtoupper(Str::random(6)) . '-' . ($i + 1);
                ShipmentBag::create([
                    'id' => (string) Str::uuid(),
                    'shipment_id' => $shipment->id,
                    'order_item_id' => $orderItemId,
                    'qr_code_token' => $qrToken,
                    'weight_estimated_kg' => $bagKg,
                    'weight_pickup_kg' => $bagKg,
                    'status' => 'packed',
                ]);
            }

            $order->update(['status' => 'REQUESTED_PICKUP']);
            ShipmentLog::create([
                'id' => (string) Str::uuid(),
                'shipment_id' => $shipment->id,
                'status' => 'REQUESTED_PICKUP',
                'status_from' => null,
                'status_to' => 'REQUESTED_PICKUP',
                'actor_id' => auth()->id(),
                'notes' => 'Petani buat bagging & request pickup.',
            ]);

            return $shipment;
        });
    }

    public function assignDriver(Shipment $shipment, string $driverId): void
    {
        DB::transaction(function () use ($shipment, $driverId) {
            $shipment->update(['driver_id' => $driverId, 'status' => 'ASSIGNED']);
            $shipment->order()->update(['status' => 'ASSIGNED']);

            ShipmentLog::create([
                'id' => (string) Str::uuid(),
                'shipment_id' => $shipment->id,
                'status' => 'ASSIGNED',
                'status_from' => 'REQUESTED_PICKUP',
                'status_to' => 'ASSIGNED',
                'actor_id' => $driverId,
                'notes' => 'Kurir mengambil tugas penjemputan (ASSIGNED).',
            ]);
        });
    }
}




