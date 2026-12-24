<?php

namespace App\Http\Controllers\Petani;

use App\Http\Controllers\Controller;
use App\Models\HarvestStock;
use App\Models\StockPriceTier;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $farmer = $user?->farmerProfile;

        if (!$farmer) {
            return view('petani.stocks.index', [
                'stocks' => collect(),
                'commodities' => Commodity::all(),
                'farmer' => null,
            ])->with('error', 'Profil petani belum lengkap. Pastikan akun memiliki data di tabel farmer_profiles.');
        }

        $stocks = HarvestStock::where('farmer_id', $user->id)
            ->with(['commodity', 'priceTiers'])
            ->latest()
            ->get();

        $commodities = Commodity::all();

        return view('petani.stocks.index', compact('stocks', 'commodities', 'farmer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,id',
            'total_qty_kg' => 'required|numeric|min:0.1',
            'harvest_date' => 'required|date',
            'planting_date' => 'required|date|before_or_equal:harvest_date',
            'location' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:100',
        ]);

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $farmer = $user?->farmerProfile;

        if (!$farmer) {
            return back()->with('error', 'Profil petani belum lengkap.');
        }

        DB::transaction(function () use ($request, $user) {
            $stock = HarvestStock::create([
                'farmer_id' => $user->id,
                'commodity_id' => $request->commodity_id,
                'total_qty_kg' => $request->total_qty_kg,
                'available_qty_kg' => $request->total_qty_kg,
                'harvest_date' => $request->harvest_date,
                'planting_date' => $request->planting_date,
                'status' => 'available',
                'approval_status' => 'pending',
            ]);

            StockPriceTier::create([
                'id' => (string) Str::uuid(),
                'harvest_stock_id' => $stock->id,
                'min_qty_kg' => 0,
                'price_per_kg' => $request->price_per_kg,
            ]);
        });

        return redirect()->route('petani.stocks.index')->with('success', 'Pengajuan stok berhasil dikirim dan menunggu ACC harga dari Admin.');
    }

    public function toggle(HarvestStock $stock)
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user || $stock->farmer_id !== $user->id) {
            abort(403);
        }

        $stock->update([
            'status' => $stock->status === 'available' ? 'expired' : 'available',
        ]);

        return back()->with('success', 'Status stok diperbarui.');
    }
}