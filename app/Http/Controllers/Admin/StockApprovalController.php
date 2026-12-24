<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HarvestStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockApprovalController extends Controller
{
    public function index()
    {
        $stocks = HarvestStock::with(['farmer', 'commodity', 'priceTiers'])
            ->orderByRaw("FIELD(approval_status, 'pending', 'approved', 'rejected')")
            ->latest()
            ->get();

        return view('admin.stock-approvals.index', compact('stocks'));
    }

    public function approve(Request $request, HarvestStock $stock)
    {
        $request->validate([
            'approved_price' => 'nullable|numeric|min:100',
            'admin_notes' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $stock) {
            if ($request->filled('approved_price')) {
                $tier = $stock->priceTiers()->first();
                if ($tier) {
                    $tier->update(['price_per_kg' => $request->approved_price]);
                } else {
                    $stock->priceTiers()->create([
                        'id' => (string) \Illuminate\Support\Str::uuid(),
                        'min_qty_kg' => 0,
                        'price_per_kg' => $request->approved_price,
                    ]);
                }
            }

            $stock->update([
                'approval_status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'admin_notes' => $request->admin_notes,
            ]);
        });

        return back()->with('success', 'Pengajuan stok berhasil disetujui.');
    }

    public function reject(Request $request, HarvestStock $stock)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:500',
        ]);

        $stock->update([
            'approval_status' => 'rejected',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        return back()->with('success', 'Pengajuan stok berhasil ditolak.');
    }
}
