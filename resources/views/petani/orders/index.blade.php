@extends('dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Daftar Order Masuk & Permintaan Pickup</h1>
        <p class="text-xs text-gray-500 mb-6">Terima order dari pengepul, buat Bagging (krat/karung), dan kirim permintaan penjemputan ke pengantar.</p>

        <div class="space-y-6">
            @forelse($orders as $order)
                <div class="border rounded-2xl p-6 bg-gray-50 space-y-4">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-2 border-b pb-4">
                        <div>
                            <span class="font-bold text-base text-gray-900">Order #{{ substr($order->id, 0, 8) }}</span>
                            <span class="ml-2 bg-blue-100 text-blue-800 text-xs px-2.5 py-0.5 rounded font-bold uppercase">{{ $order->status }}</span>
                            <p class="text-xs text-gray-600 mt-1">Pengepul: <span class="font-semibold">{{ $order->buyer->name }}</span> ({{ $order->buyer->buyerProfile?->company_name ?? '-' }})</p>
                        </div>
                        <div class="text-left md:text-right">
                            <p class="text-sm font-extrabold text-emerald-700">Total: Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            <p class="text-xs text-gray-500">Escrow: Rp {{ number_format($order->escrow_amount, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Items Detail -->
                    <div class="text-xs text-gray-700 space-y-1">
                        @foreach($order->items as $item)
                            <p>• Komoditas: <span class="font-bold">{{ $item->harvestStock->commodity->name ?? 'Komoditas' }}</span> | Qty: <span class="font-bold">{{ $item->qty_kg }} Kg</span> (@ Rp {{ number_format($item->price_per_kg, 0, ',', '.') }})</p>
                        @endforeach
                    </div>

                    <!-- Aksi Berdasarkan Status -->
                    @if($order->status === 'PENDING')
                        <div class="flex space-x-3 pt-2">
                            <form action="{{ route('petani.orders.respond', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="accept">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow">Terima Order</button>
                            </form>
                            <form action="{{ route('petani.orders.respond', $order) }}" method="POST">
                                @csrf
                                <input type="hidden" name="action" value="reject">
                                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow">Tolak Order</button>
                            </form>
                        </div>
                    @elseif($order->status === 'CONFIRMED')
                        <!-- Form Buat Bagging & Request Pickup -->
                        <form action="{{ route('petani.orders.pickup', $order) }}" method="POST" class="bg-white p-4 rounded-xl border space-y-3">
                            @csrf
                            <p class="text-xs font-bold text-gray-800">Buat Bagging (Pembagian Karung/Krat untuk Pengantaran):</p>
                            <div id="bag-inputs-{{ $order->id }}" class="space-y-2">
                                <div class="flex gap-2">
                                    <input type="number" step="0.1" name="bags[]" value="{{ $order->items->sum('qty_kg') }}" placeholder="Berat Karung 1 (Kg)" required class="border rounded-xl px-3 py-2 text-xs w-full">
                                </div>
                            </div>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow">
                                Kirim Permintaan Penjemputan ke Distribusi
                            </button>
                        </form>
                    @else
                        <p class="text-xs font-semibold text-emerald-600">Status Order: {{ $order->status }} (Sudah dalam proses penjemputan/pengiriman).</p>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 text-gray-400 text-sm">Belum ada order masuk dari pengepul.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
