<?php

namespace App\Http\Controllers\Pengepul;

use App\Http\Controllers\Controller;
use App\Models\HarvestStock;
use App\Models\Commodity;
use App\Models\Region;
use App\Models\Order;
use App\Services\OrderTransactionService;
use App\Services\RajaOngkirService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CatalogController extends Controller
{
    protected OrderTransactionService $orderService;
    protected RajaOngkirService $rajaOngkirService;

    public function __construct(OrderTransactionService $orderService, RajaOngkirService $rajaOngkirService)
    {
        $this->orderService = $orderService;
        $this->rajaOngkirService = $rajaOngkirService;
    }

    /**
     * Tampilkan katalog HarvestStock yang disetujui Admin, status available, dan sisa qty > 0.
     */
    public function index(Request $request)
    {
        $query = HarvestStock::where('status', 'available')
            ->where('approval_status', 'approved')
            ->where('available_qty_kg', '>', 0)
            ->whereHas('farmer', function ($q) {
                $q->where('is_verified', true);
            })
            ->with(['commodity', 'farmer.farmerProfile', 'priceTiers']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('commodity', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })->orWhereHas('farmer', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                });
            });
        }

        if ($request->filled('commodity_id')) {
            $query->where('commodity_id', $request->commodity_id);
        }

        $stocks = $query->latest()->get();
        $commodities = Commodity::all();
        $regions = Region::all();

        return view('pengepul.catalog.index', compact('stocks', 'commodities', 'regions'));
    }

    /**
     * Endpoint API internal untuk estimasi ongkos kirim.
     */
    public function estimateShipping(Request $request)
    {
        $request->validate([
            'region_id' => ['required', 'exists:regions,id'],
            'qty_kg' => ['required', 'numeric', 'min:0.1'],
        ]);

        $region = Region::find($request->region_id);
        $weightGram = (float) $request->qty_kg * 1000;

        $shippingData = $this->rajaOngkirService->calculateCost(
            '23',
            $region->rajaongkir_city_id,
            $weightGram,
            'jne'
        );

        return response()->json([
            'success' => true,
            'shipping_cost' => $shippingData['shipping_cost'],
            'courier' => $shippingData['courier'],
            'service' => $shippingData['service'],
            'is_fallback' => $shippingData['is_fallback'],
            'formatted_cost' => 'Rp ' . number_format($shippingData['shipping_cost'], 0, ',', '.'),
        ]);
    }

    /**
     * Proses pemesanan langsung (checkout) dari Pengepul ke Stok Panen Petani dengan data lengkap.
     */
    public function storeOrder(Request $request, HarvestStock $stock)
    {
        $request->validate([
            'qty_kg' => ['required', 'numeric', 'min:0.1', 'max:' . $stock->available_qty_kg],
            'store_name' => ['required', 'string', 'max:255'],
            'region_id' => ['required', 'exists:regions,id'],
            'delivery_address' => ['required', 'string', 'max:500'],
            'buyer_phone' => ['required', 'string', 'max:30'],
            'buyer_email' => ['required', 'email', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $region = Region::findOrFail($request->region_id);
            $weightGram = (float) $request->qty_kg * 1000;
            $shippingData = $this->rajaOngkirService->calculateCost(
                '23',
                $region->rajaongkir_city_id,
                $weightGram,
                'jne'
            );

            $shippingCost = $shippingData['shipping_cost'] ?? 0;

            $order = $this->orderService->checkout(
                buyerId: Auth::id(),
                harvestStockId: $stock->id,
                qtyKg: (float) $request->qty_kg,
                shippingFee: (float) $shippingCost,
                shippingAddress: $request->delivery_address,
                notes: $request->notes
            );

            // Update additional fields on order created by orderService if needed
            $order->update([
                'store_name' => $request->store_name,
                'region_id' => $request->region_id,
                'delivery_address' => $request->delivery_address,
                'buyer_phone' => $request->buyer_phone,
                'buyer_email' => $request->buyer_email,
                'shipping_cost' => $shippingCost,
                'shipping_courier' => $shippingData['courier'] ?? 'jne',
                'shipping_service' => $shippingData['service'] ?? 'REG',
            ]);

            return redirect()->route('pengepul.orders.index')->with('success', 'Pesanan berhasil dibuat! Dana sebesar Rp ' . number_format($order->total_amount, 0, ',', '.') . ' telah ditahan di ESCROW, menunggu konfirmasi Petani (Order #' . substr($order->id, 0, 8) . ').');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Checkout Error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage())->withInput();
        }
    }
}



