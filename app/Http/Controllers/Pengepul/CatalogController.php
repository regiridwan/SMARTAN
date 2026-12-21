<?php

namespace App\Http\Controllers\Pengepul;

use App\Http\Controllers\Controller;
use App\Models\HarvestStock;
use App\Models\Order;
use App\Services\OrderTransactionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CatalogController extends Controller
{
    protected OrderTransactionService $orderService;

    public function __construct(OrderTransactionService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $stocks = HarvestStock::where('is_active', true)
            ->whereHas('farmer.userProfile', function ($q) {
                $q->where('is_verified', true);
            })
            ->with(['commodity', 'farmer.userProfile', 'priceTiers'])
            ->latest()
            ->get();

        $orders = Order::where('buyer_id', auth()->id())->with(['items.harvestStock.commodity', 'shipment'])->latest()->get();

        return view('pengepul.catalog.index', compact('stocks', 'orders'));
    }

    public function checkout(Request $request)
    {
        $request->validate([
            'harvest_stock_id' => 'required|exists:harvest_stocks,id',
            'qty_kg' => 'required|numeric|min:0.1',
            'shipping_fee' => 'required|numeric|min:0',
        ]);

        try {
            $order = $this->orderService->checkout(
                auth()->id(),
                $request->harvest_stock_id,
                $request->qty_kg,
                $request->shipping_fee
            );

            return redirect()->route('pengepul.catalog.index')->with('success', 'Checkout berhasil! Dana telah ditahan di ESCROW, menunggu konfirmasi Petani (Order #' . substr($order->id, 0, 8) . ').');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

