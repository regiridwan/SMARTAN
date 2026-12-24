<?php

namespace App\Http\Controllers\Petani;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderTransactionService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderTransactionService $orderService;

    public function __construct(OrderTransactionService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $user = auth()->user();
        // harvest_stocks.farmer_id merujuk langsung ke users.id
        $orders = Order::whereHas('items.harvestStock', function ($q) use ($user) {
            $q->where('farmer_id', $user->id);
        })->with(['buyer', 'items.harvestStock.commodity', 'shipment'])->latest()->get();

        return view('petani.orders.index', compact('orders'));
    }

    public function respond(Request $request, Order $order)
    {
        $request->validate([
            'action' => 'required|in:accept,reject',
        ]);

        try {
            $this->orderService->respondOrder($order, $request->action);
            return back()->with('success', $request->action === 'accept' ? 'Order diterima.' : 'Order ditolak dan dana dikembalikan ke pengepul.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function requestPickup(Request $request, Order $order)
    {
        $request->validate([
            'bags' => 'required|array|min:1',
            'bags.*' => 'required|numeric|min:0.1',
        ]);

        try {
            $this->orderService->requestPickup($order, $request->bags);
            return back()->with('success', 'Bagging berhasil dibuat dan permintaan penjemputan dikirim ke pool pengantar.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

