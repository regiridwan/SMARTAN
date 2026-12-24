<?php

namespace App\Http\Controllers\Pengepul;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('buyer_id', Auth::id())
            ->with([
                'items.harvestStock.commodity', 
                'items.harvestStock.farmer.farmerProfile', 
                'shipment.driver', 
                'shipment.bags', 
                'shipment.logs' => fn($q) => $q->latest()
            ])
            ->latest()
            ->get();

        return view('pengepul.orders.index', compact('orders'));
    }
}

