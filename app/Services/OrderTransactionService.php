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

    public function checkout(string $buyerId, string $harvestStockId, float $qtyKg, float $shippingFee): Order
    {
        return DB::transaction(function () use ($buyerId, $harvestStockId, $qtyKg, $shippingFee) {
            $stock = HarvestStock::where('id', $harvestStockId)->lockForUpdate()->first();
            if (!$stock || $stock->total_qty_kg < $qtyKg) {
                throw ValidationException::withMessages(['qty_kg' => ['Stok tidak mencukupi.']]);
            }

            $pricePerKg = $stock->priceTiers()->where('min_qty_kg', '<=', $qtyKg)->orderBy('min_qty_kg', 'desc')->value('price_per_kg')
                ?? $stock->priceTiers()->orderBy('min_qty_kg', 'asc')->value('price_per_kg') ?? 10000;

            $goodsAmount = $qtyKg * $pricePerKg;
            $totalAmount = $goodsAmount + $shippingFee;

            $stock->total_qty_kg -= $qtyKg;
            $stock->save();

            $order = Order::create([
                'id' => (string) Str::uuid(),
                'buyer_id' => $buyerId,
                'total_amount' => $totalAmount,
                'escrow_amount' => $totalAmount,
                'shipping_fee' => $shippingFee,
                'status' => 'PENDING',
            ]);

            OrderItem::create([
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

            foreach ($bagsData as $i => $bagKg) {
                ShipmentBag::create([
                    'id' => (string) Str::uuid(),
                    'shipment_id' => $shipment->id,
                    'qr_code' => 'BAG-' . strtoupper(Str::random(6)) . '-' . ($i + 1),
                    'weight_pickup_kg' => $bagKg,
                    'condition' => 'GOOD',
                ]);
            }

            $order->update(['status' => 'REQUESTED_PICKUP']);
            ShipmentLog::create([
                'id' => (string) Str::uuid(),
                'shipment_id' => $shipment->id,
                'actor_id' => auth()->id(),
                'status_from' => null,
                'status_to' => 'REQUESTED_PICKUP',
                'notes' => 'Petani buat bagging & request pickup.',
            ]);

            return $shipment;
        });
    }

    public function assignDriver(Shipment $shipment, string $driverId): void
    {
        $shipment->update(['driver_id' => $driverId, 'status' => 'ASSIGNED']);
        ShipmentLog::create([
            'id' => (string) Str::uuid(),
            'shipment_id' => $shipment->id,
            'actor_id' => $driverId,
            'status_from' => 'REQUESTED_PICKUP',
            'status_to' => 'ASSIGNED',
            'notes' => 'Kurir ambil tugas penjemputan.',
        ]);
    }
}
