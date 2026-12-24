<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Order::with([
            'buyer',
            'items.harvestStock.commodity',
            'items.harvestStock.farmer.farmerProfile',
            'shipment.driver',
            'shipment.bags',
            'shipment.logs',
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('store_name', 'like', "%{$search}%")
                  ->orWhereHas('buyer', function ($qb) use ($search) {
                      $qb->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        $stats = [
            'total' => Order::count(),
            'shipping' => Order::whereIn('status', ['REQUESTED_PICKUP', 'ASSIGNED', 'ON_THE_WAY_PICKUP', 'LOADED', 'IN_TRANSIT', 'ARRIVED'])->count(),
            'completed' => Order::where('status', 'COMPLETED')->count(),
        ];

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('admin.monitoring.index', compact('orders', 'stats', 'search', 'status'));
    }

    public function show(Order $order)
    {
        $order->load([
            'buyer',
            'items.harvestStock.commodity',
            'items.harvestStock.farmer.farmerProfile',
            'shipment.driver',
            'shipment.bags',
            'shipment.logs' => fn($q) => $q->latest(),
        ]);

        return view('admin.monitoring.show', compact('order'));
    }
}
