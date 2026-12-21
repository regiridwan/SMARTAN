<?php

namespace App\Http\Controllers\Pengantar;

use App\Http\Controllers\Controller;
use App\Models\Shipment;
use App\Models\ShipmentBag;
use App\Models\ShipmentLog;
use App\Services\OrderTransactionService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShipmentController extends Controller
{
    protected OrderTransactionService $orderService;

    public function __construct(OrderTransactionService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $driverId = auth()->id();
        $availableShipments = Shipment::where('status', 'REQUESTED_PICKUP')->with(['order.items.harvestStock.farmer.userProfile', 'bags'])->get();
        $myShipments = Shipment::where('driver_id', $driverId)->with(['order.buyer.buyerProfile', 'bags', 'logs'])->latest()->get();

        return view('pengantar.shipments.index', compact('availableShipments', 'myShipments'));
    }

    public function claim(Shipment $shipment)
    {
        if ($shipment->status !== 'REQUESTED_PICKUP') {
            return back()->with('error', 'Tugas penjemputan sudah diambil kurir lain atau tidak valid.');
        }

        $this->orderService->assignDriver($shipment, auth()->id());
        return back()->with('success', 'Tugas penjemputan berhasil diambil. Silakan menuju lokasi kebun petani.');
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $request->validate([
            'status' => 'required|in:ON_THE_WAY_PICKUP,LOADED,IN_TRANSIT,ARRIVED',
            'notes' => 'nullable|string|max:255',
            'weights' => 'nullable|array',
            'weights.*' => 'nullable|numeric|min:0.1',
        ]);

        $oldStatus = $shipment->status;
        $newStatus = $request->status;

        if ($newStatus === 'LOADED' && $request->has('weights')) {
            foreach ($request->weights as $bagId => $weight) {
                ShipmentBag::where('id', $bagId)->update(['weight_pickup_kg' => $weight]);
            }
        }

        $shipment->update(['status' => $newStatus]);

        ShipmentLog::create([
            'id' => (string) Str::uuid(),
            'shipment_id' => $shipment->id,
            'actor_id' => auth()->id(),
            'status_from' => $oldStatus,
            'status_to' => $newStatus,
            'notes' => $request->notes ?? 'Update status perjalanan ke ' . $newStatus,
        ]);

        return back()->with('success', 'Status pengiriman berhasil diperbarui ke ' . $newStatus);
    }
}

