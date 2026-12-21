@extends('dashboard')
@section('content')
<div class="space-y-6">
    <!-- Katalog Stok & Checkout -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Katalog Stok Panen (Petani Terverifikasi)</h1>
        <p class="text-xs text-gray-500 mb-6">Pilih komoditas dan lakukan pemesanan (Checkout). Dana Anda akan ditahan aman di sistem ESCROW.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($stocks as $stock)
                <div class="border rounded-2xl p-5 bg-gray-50 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-base text-gray-900">{{ $stock->commodity->name }}</span>
                            <span class="bg-emerald-100 text-emerald-800 text-xs px-2 py-0.5 rounded font-bold">Tersedia</span>
                        </div>
                        <p class="text-xs text-gray-600">Petani: <span class="font-bold">{{ $stock->farmer->userProfile->name ?? 'Petani' }}</span></p>
                        <p class="text-xs text-gray-600">Stok: <span class="font-extrabold text-emerald-700">{{ $stock->total_qty_kg }} Kg</span></p>
                        <p class="text-xs text-gray-600">Harga: Rp {{ number_format($stock->priceTiers->first()?->price_per_kg ?? 0, 0, ',', '.') }} / Kg</p>
                        <p class="text-xs text-gray-500 mt-1">Lokasi: {{ $stock->location }}</p>
                    </div>

                    <!-- Form Checkout -->
                    <form action="{{ route('pengepul.catalog.checkout') }}" method="POST" class="space-y-3 pt-3 border-t">
                        @csrf
                        <input type="hidden" name="harvest_stock_id" value="{{ $stock->id }}">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah Beli (Kg)</label>
                            <input type="number" step="0.1" name="qty_kg" max="{{ $stock->total_qty_kg }}" placeholder="Qty (Kg)" required class="w-full border rounded-xl px-3 py-2 text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Estimasi Ongkir (Rp)</label>
                            <input type="number" name="shipping_fee" value="50000" required class="w-full border rounded-xl px-3 py-2 text-xs">
                        </div>
                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow">
                            🛒 Checkout & Tahan Escrow
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-400 text-sm">Tidak ada stok panen dari petani terverifikasi saat ini.</div>
            @endforelse
        </div>
    </div>

    <!-- Riwayat Pesanan Pengepul -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Riwayat Pesanan Saya</h2>
        <div class="space-y-4">
            @forelse($orders as $order)
                <div class="border rounded-2xl p-5 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-sm text-gray-900">Order #{{ substr($order->id, 0, 8) }}</span>
                            <span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded font-bold uppercase">{{ $order->status }}</span>
                        </div>
                        <p class="text-xs text-gray-600 mt-1">Total Biaya: Rp {{ number_format($order->total_amount, 0, ',', '.') }} (Escrow: Rp {{ number_format($order->escrow_amount, 0, ',', '.') }})</p>
                        <p class="text-xs text-gray-500">Status Pengiriman: {{ $order->shipment?->status ?? 'Belum ada pengiriman' }}</p>
                    </div>
                </div>
            @empty
                <div class="text-center py-6 text-gray-400 text-sm">Anda belum melakukan pemesanan.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
