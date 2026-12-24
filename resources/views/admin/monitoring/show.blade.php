@extends('dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <a href="{{ route('admin.monitoring.index') }}" class="text-purple-600 hover:text-purple-700 text-xs font-bold uppercase tracking-wider flex items-center">
                &larr; Kembali ke Daftar Monitoring
            </a>
            <h1 class="text-xl font-extrabold text-slate-900 mt-1">Detail Tracking Pesanan #{{ $order->id }}</h1>
            <p class="text-xs text-slate-500">Dibuat pada {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div>
            @php
                $statusColor = match($order->status) {
                    'PENDING' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'CONFIRMED' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'REQUESTED_PICKUP' => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                    'ASSIGNED', 'ON_THE_WAY_PICKUP', 'LOADED', 'IN_TRANSIT', 'ARRIVED' => 'bg-purple-100 text-purple-800 border-purple-300 animate-pulse',
                    'COMPLETED' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    'CANCELLED' => 'bg-rose-100 text-rose-800 border-rose-300',
                    'DISPUTED' => 'bg-orange-100 text-orange-800 border-orange-300',
                    default => 'bg-slate-100 text-slate-800 border-slate-300'
                };
            @endphp
            <span class="px-4 py-1.5 text-xs font-extrabold rounded-full border {{ $statusColor }}">
                Status: {{ $order->status }}
            </span>
        </div>
    </div>

    <!-- Grid Kartu Detail -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- 1. Ringkasan Order & Escrow -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2 flex items-center justify-between">
                <span>Ringkasan Order & Escrow</span>
                <span class="text-xs font-mono font-normal text-slate-500">UUID: {{ $order->id }}</span>
            </h2>
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-500 block">Subtotal Komoditas</span>
                    <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($order->subtotal ?? ($order->total_amount - ($order->shipping_fee ?? 0)), 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Ongkos Kirim (Shipping Fee)</span>
                    <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($order->shipping_fee ?? 0, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Total Escrow Ditahan</span>
                    <span class="font-bold text-purple-700 text-sm">Rp {{ number_format($order->escrow_amount ?? $order->total_amount, 0, ',', '.') }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Total Tagihan</span>
                    <span class="font-bold text-slate-900 text-sm">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                </div>
            </div>
            @if($order->notes)
                <div class="pt-2 border-t border-slate-100 text-xs">
                    <span class="text-slate-500 block font-semibold">Catatan Pengepul:</span>
                    <p class="text-slate-700 mt-1 italic bg-slate-50 p-2.5 rounded-xl">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <!-- 2. Asal — Data Petani -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2">Asal — Data Petani & Kebun</h2>
            @php
                $firstItem = $order->items->first();
                $farmer = $firstItem?->harvestStock?->farmer;
                $profile = $farmer?->farmerProfile;
            @endphp
            @if($farmer)
                <div class="space-y-3 text-xs">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Petani</span>
                        <span class="font-bold text-slate-900">{{ $farmer->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. HP / Kontak</span>
                        <span class="font-bold text-slate-900">{{ $farmer->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Nama Kebun</span>
                        <span class="font-bold text-slate-900">{{ $profile->farm_name ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Alamat Kebun</span>
                        <p class="font-semibold text-slate-800 mt-0.5 bg-slate-50 p-2.5 rounded-xl">{{ $profile->address ?? ($firstItem->harvestStock->location ?? '-') }}</p>
                    </div>
                </div>
            @else
                <p class="text-xs text-slate-400 italic">Informasi petani tidak tersedia.</p>
            @endif
        </div>
    </div>
</div>
    <!-- Grid Kartu Detail 2 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
        <!-- 3. Tujuan — Data Pengepul -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2">Tujuan — Data Pengepul & Toko</h2>
            <div class="space-y-3 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Pengepul</span>
                    <span class="font-bold text-slate-900">{{ $order->buyer->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Nama Toko / Usaha</span>
                    <span class="font-bold text-purple-700">{{ $order->store_name ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">No. HP / Kontak</span>
                    <span class="font-bold text-slate-900">{{ $order->buyer_phone ?? ($order->buyer->phone ?? '-') }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Email</span>
                    <span class="font-bold text-slate-900">{{ $order->buyer_email ?? ($order->buyer->email ?? '-') }}</span>
                </div>
                <div>
                    <span class="text-slate-500 block">Alamat Pengiriman (Delivery Address)</span>
                    <p class="font-semibold text-slate-800 mt-0.5 bg-slate-50 p-2.5 rounded-xl">{{ $order->delivery_address ?? ($order->shipping_address ?? '-') }}</p>
                </div>
            </div>
        </div>

        <!-- 4. Rincian Komoditas & Qty -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2">Rincian Komoditas Pesanan</h2>
            <div class="space-y-3">
                @forelse($order->items as $item)
                    <div class="p-3 bg-slate-50 rounded-xl space-y-1 text-xs">
                        <div class="flex justify-between items-center font-bold text-slate-900 text-sm">
                            <span>{{ $item->harvestStock->commodity->name ?? 'Komoditas' }}</span>
                            <span>Rp {{ number_format($item->subtotal ?? ($item->quantity_kg * $item->price_per_kg), 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Kuantitas: {{ number_format($item->quantity_kg, 2) }} Kg</span>
                            <span>Harga: Rp {{ number_format($item->price_per_kg, 0, ',', '.') }} / Kg</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 italic">Tidak ada item komoditas.</p>
                @endforelse
            </div>
        </div>
    </div>

@endsection

    <!-- 5. Logistik, Driver & Daftar Bagging (Karung/Krat) -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4 mt-6">
        <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2 flex items-center justify-between">
            <span>Logistik, Driver & Daftar Karung/Krat (Bagging)</span>
            @if($order->shipment && $order->shipment->driver)
                <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-1 rounded-full">
                    Driver: {{ $order->shipment->driver->name }} ({{ $order->shipment->driver->phone ?? '-' }})
                </span>
            @else
                <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-3 py-1 rounded-full">Driver Belum Ditugaskan</span>
            @endif
        </h2>

        @if($order->shipment && $order->shipment->bags->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 font-bold text-slate-600 uppercase">
                            <th class="px-4 py-2.5">QR Code Token</th>
                            <th class="px-4 py-2.5">Berat Pickup (Kg)</th>
                            <th class="px-4 py-2.5">Berat Buyer (Kg)</th>
                            <th class="px-4 py-2.5">Susut (Kg)</th>
                            <th class="px-4 py-2.5">Kondisi / Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($order->shipment->bags as $bag)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-mono font-bold text-purple-700">{{ $bag->qr_code_token ?? ($bag->qr_code ?? '-') }}</td>
                                <td class="px-4 py-3 font-semibold">{{ number_format($bag->weight_pickup_kg, 2) }} Kg</td>
                                <td class="px-4 py-3 font-semibold">{{ $bag->weight_buyer_kg !== null ? number_format($bag->weight_buyer_kg, 2) . ' Kg' : '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-orange-600">{{ number_format($bag->shrinkage_kg ?? 0, 2) }} Kg</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 text-[11px] font-extrabold rounded-full 
                                        @if(($bag->condition ?? $bag->status) === 'GOOD' || $bag->status === 'scanned_buyer') bg-emerald-100 text-emerald-800
                                        @elseif(($bag->condition ?? $bag->status) === 'DAMAGED') bg-amber-100 text-amber-800
                                        @elseif(($bag->condition ?? $bag->status) === 'REJECTED' || $bag->status === 'rejected') bg-rose-100 text-rose-800
                                        @else bg-slate-100 text-slate-700 @endif">
                                        {{ $bag->condition ?? $bag->status }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-xs text-slate-400 italic py-2">Belum ada data bagging (karung/krat) terdaftar untuk pengiriman ini.</p>
        @endif
    </div>

    <!-- 6. Timeline Perjalanan (Shipment Logs) -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm space-y-4 mt-6">
        <h2 class="text-sm font-extrabold text-slate-900 border-b border-slate-100 pb-2">Timeline Perjalanan & Riwayat Logistik (Shipment Logs)</h2>
        
        @if($order->shipment && $order->shipment->logs->count() > 0)
            <div class="relative pl-6 space-y-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                @foreach($order->shipment->logs as $log)
                    <div class="relative flex items-start space-x-4">
                        <div class="absolute -left-6 mt-1 w-4 h-4 rounded-full bg-purple-600 border-4 border-white shadow-sm"></div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 w-full space-y-1">
                            <div class="flex justify-between items-center">
                                <span class="px-2.5 py-0.5 text-[11px] font-extrabold rounded-full bg-purple-100 text-purple-800">
                                    {{ $log->status ?? 'UPDATE' }}
                                </span>
                                <span class="text-[11px] text-slate-500 font-semibold">{{ $log->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            @if($log->notes)
                                <p class="text-xs text-slate-700 mt-2">{{ $log->notes }}</p>
                            @endif
                            @if($log->latitude && $log->longitude)
                                <p class="text-[10px] text-slate-400 font-mono mt-1">Koordinat GPS: {{ $log->latitude }}, {{ $log->longitude }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-center text-slate-400 text-xs italic bg-slate-50 rounded-2xl">
                Belum ada catatan riwayat perjalanan (shipment_logs) tercatat untuk pesanan ini.
            </div>
        @endif
    </div>
