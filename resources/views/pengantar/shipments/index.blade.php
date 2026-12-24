@extends('dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Halaman -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Tugas Penjemputan & Pengiriman (Kurir/Pengantar)</h1>
        <p class="text-xs text-slate-500">Ambil tugas penjemputan dari kebun petani, perbarui berat pickup di kebun, dan lacak pengiriman hingga tiba di pengepul.</p>
    </div>

    <!-- Tab 1: Tugas Tersedia (REQUESTED_PICKUP) -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <h2 class="text-base font-extrabold text-slate-900">📦 Tugas Penjemputan Tersedia (Belum Diambil)</h2>
        <div class="space-y-4">
            @forelse($availableShipments as $shipment)
                <div class="border border-slate-200 rounded-2xl p-5 bg-slate-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="space-y-2">
                        <div class="flex items-center space-x-3">
                            <span class="font-extrabold text-sm text-slate-900">Shipment #{{ substr($shipment->id, 0, 8) }}</span>
                            <span class="bg-indigo-100 text-indigo-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase">
                                {{ $shipment->status }}
                            </span>
                        </div>
                        @foreach($shipment->order->items as $item)
                            <p class="text-xs text-slate-700">
                                • <span class="font-bold text-slate-900">{{ $item->harvestStock->commodity->name ?? 'Komoditas' }}</span> 
                                — Qty: <span class="font-bold text-emerald-700">{{ $item->qty_kg }} Kg</span>
                                | Petani: <span class="font-semibold">{{ $item->harvestStock->farmer->name ?? '-' }}</span>
                            </p>
                        @endforeach
                        <p class="text-xs text-slate-500">
                            Alamat Kebun / Pickup: <span class="font-semibold text-slate-800">{{ $shipment->order->items->first()?->harvestStock->location ?? 'Kebun Petani' }}</span>
                        </p>
                        <p class="text-xs text-slate-500">
                            Total Karung/Krat (Bagging): <span class="font-bold text-slate-900">{{ $shipment->bags->count() }} Karung</span> 
                            (Total Berat: {{ $shipment->bags->sum('weight_estimated_kg') }} Kg)
                        </p>
                    </div>

                    <form action="{{ route('pengantar.shipments.claim', $shipment->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                            🚚 Ambil Tugas Ini
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    Belum ada tugas penjemputan baru yang tersedia.
                </div>
            @endforelse
        </div>
    <!-- Tab 2: Tugas Saya / Aktif -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <h2 class="text-base font-extrabold text-slate-900">🚚 Tugas Penjemputan & Pengiriman Saya</h2>
        <div class="space-y-6">
            @forelse($myShipments as $shipment)
                @php
                    $status = $shipment->status;
                    $statusBadge = match($status) {
                        'ASSIGNED' => 'bg-purple-100 text-purple-800',
                        'ON_THE_WAY_PICKUP' => 'bg-amber-100 text-amber-800',
                        'LOADED' => 'bg-blue-100 text-blue-800',
                        'IN_TRANSIT' => 'bg-sky-100 text-sky-800',
                        'ARRIVED' => 'bg-emerald-100 text-emerald-800',
                        default => 'bg-slate-100 text-slate-800'
                    };
                @endphp
                <div class="border border-slate-200 rounded-2xl p-6 bg-slate-50 space-y-4">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 border-b border-slate-200 pb-4">
                        <div>
                            <div class="flex items-center space-x-3">
                                <span class="font-extrabold text-base text-slate-900">Shipment #{{ substr($shipment->id, 0, 8) }}</span>
                                <span class="text-xs px-3 py-1 rounded-full font-extrabold uppercase {{ $statusBadge }}">
                                    {{ $status }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1">
                                Pengepul Tujuan: <span class="font-semibold text-slate-800">{{ $shipment->order->buyer->name ?? '-' }}</span> 
                                ({{ $shipment->order->shipping_address }})
                            </p>
                    <!-- Karung/Krat & Input Timbangan -->
                    <form action="{{ route('pengantar.shipments.status', $shipment->id) }}" method="POST" class="space-y-4 bg-white p-4 rounded-xl border border-slate-200">
                        @csrf
                        @method('PATCH')
                        
                        <div class="space-y-2">
                            <p class="text-xs font-bold text-slate-800">Daftar Karung / Krat (Bagging) & Verifikasi Berat Timbangan Fisik:</p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($shipment->bags as $bag)
                                    <div class="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                                        <div>
                                            <p class="font-bold text-slate-800">{{ $bag->bag_code }}</p>
                                            <p class="text-[11px] text-slate-500">Estimasi Petani: {{ $bag->weight_estimated_kg }} Kg</p>
                                        </div>
                                        <div class="w-32">
                                            <label class="block text-[10px] font-semibold text-slate-500 mb-0.5">Berat Aktual (Kg)</label>
                                            <input type="number" step="0.1" min="0.1" name="weights[{{ $bag->id }}]" 
                                                value="{{ $bag->weight_pickup_kg ?? $bag->weight_estimated_kg }}" 
                                                {{ in_array($status, ['ARRIVED', 'IN_TRANSIT']) ? 'readonly' : '' }}
                                                class="w-full border border-slate-300 rounded-lg px-2.5 py-1 text-xs focus:ring-2 focus:ring-blue-500">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        </div>
                        <span class="text-xs text-slate-400">{{ $shipment->created_at->format('d M Y, H:i') }}</span>
                    </div>
    </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Perbarui Status Perjalanan</label>
                                <select name="status" required class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">-- Pilih Status Selanjutnya --</option>
                                    @if($status === 'ASSIGNED')
                                        <option value="ON_THE_WAY_PICKUP">🚚 Menuju Lokasi Kebun Petani (ON_THE_WAY_PICKUP)</option>
                                    @endif
                                    @if(in_array($status, ['ASSIGNED', 'ON_THE_WAY_PICKUP']))
                                        <option value="LOADED">📦 Selesai Timbang di Kebun & Muat Barang (LOADED)</option>
                                    @endif
                                    @if(in_array($status, ['IN_TRANSIT', 'LOADED', 'ASSIGNED', 'ON_THE_WAY_PICKUP']))
                                        <option value="IN_TRANSIT">🚀 Perjalanan Menuju Gudang Pengepul (IN_TRANSIT)</option>
                                    @endif
                                    @if(in_array($status, ['IN_TRANSIT', 'LOADED']))
                                        <option value="ARRIVED">🏁 Tiba di Gudang Pengepul (ARRIVED - Siap QC)</option>
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan / Keterangan (Opsional)</label>
                                <input type="text" name="notes" placeholder="Cth: Kondisi muatan aman, cuaca cerah..." class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>

                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                            💾 Perbarui Status Pengiriman
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 text-slate-400 text-xs">
                    Anda belum mengambil tugas pengiriman. Silakan ambil tugas dari daftar di atas.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection