<?php

namespace App\Http\Controllers\Petani;

use App\Http\Controllers\Controller;
use App\Models\HarvestStock;
use App\Models\StockPriceTier;
use App\Models\Commodity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index()
    {
        $farmer = auth()->user()->farmerProfile;
        if (!$farmer) {
            return redirect()->route('dashboard')->with('error', 'Profil petani belum lengkap.');
        }

        $stocks = HarvestStock::where('farmer_id', $farmer->id)->with(['commodity', 'priceTiers'])->latest()->get();
        $commodities = Commodity::all();

        return view('petani.stocks.index', compact('stocks', 'commodities', 'farmer'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'commodity_id' => 'required|exists:commodities,id',
            'total_qty_kg' => 'required|numeric|min:0.1',
            'harvest_date' => 'required|date',
            'location' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:100',
        ]);

        $farmer = auth()->user()->farmerProfile;
        if (!$farmer) {
            return back()->with('error', 'Profil petani belum lengkap.');
        }

        DB::transaction(function () use ($request, $farmer) {
            $stock = HarvestStock::create([
                'id' => (string) Str::uuid(),
                'farmer_id' => $farmer->id,
                'commodity_id' => $request->commodity_id,
                'total_qty_kg' => $request->total_qty_kg,
                'harvest_date' => $request->harvest_date,
                'location' => $request->location,
                'is_active' => true,
            ]);

            StockPriceTier::create([
                'id' => (string) Str::uuid(),
                'harvest_stock_id' => $stock->id,
                'min_qty_kg' => 0,
                'price_per_kg' => $request->price_per_kg,
            ]);
        });

        return redirect()->route('petani.stocks.index')->with('success', 'Stok panen berhasil ditambahkan.');
    }

    public function toggle(HarvestStock $stock)
    {
        $farmer = auth()->user()->farmerProfile;
        if ($stock->farmer_id !== $farmer->id) {
            abort(403);
        }

        $stock->update(['is_active' => !$stock->is_active]);
        return back()->with('success', 'Status stok diperbarui.');
    }
}

