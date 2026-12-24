@extends('dashboard')

@section('content')
<div class="space-y-6">
    <!-- Header Halaman -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
        <h1 class="text-xl font-extrabold text-slate-900 mb-1">Riwayat Pesanan & Tracking Perjalanan (Pengepul)</h1>
        <p class="text-xs text-slate-500">Pantau status pesanan, informasi kurir pengantar, detail karung muatan, dan riwayat perjalanan (timeline) secara real-time.</p>
    </div>

    <!-- Daftar Pesanan -->
    <div class="space-y-6">
        @forelse($orders as $order)
            @php
                $status = $order->status;
                $statusBadge = match($status) {
                    'PENDING' => 'bg-amber-100 text-amber-800',
                    'CONFIRMED' => 'bg-blue-100 text-blue-800',
                    'REQUESTED_PICKUP' => 'bg-indigo-100 text-indigo-800',
                    'ASSIGNED', 'ON_THE_WAY_PICKUP', 'LOADED' => 'bg-purple-100 text-purple-800',
                    'IN_TRANSIT', 'ARRIVED' => 'bg-sky-100 text-sky-800',
                    'COMPLETED' => 'bg-emerald-100 text-emerald-800',
                    'DISPUTED' => 'bg-red-100 text-red-800',
                    default => 'bg-slate-100 text-slate-800'
                };
                $shipment = $order->shipment;
            @endphp
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 space-y-5">
                <!-- Top Info -->
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-slate-200 pb-4">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-3">
                            <span class="font-extrabold text-base text-slate-900">Order #{{ substr($order->id, 0, 8) }}</span>
                            <span class="text-xs px-3 py-1 rounded-full font-extrabold uppercase {{ $statusBadge }}">
                                {{ $status }}
                            </span>
                        </div>
                        <p class="text-xs text-slate-400">Dibuat: {{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>

                    @if($status === 'ARRIVED')
                        <a href="{{ route('pengepul.qc.index') }}" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition shadow-sm">
                            🔍 QC V2
                        </a>
                    @endif
                </div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1">
                        <p class="font-bold text-slate-800 uppercase">📦 Komoditas</p>
                        @foreach($order->items as $item)
                            <p>• <span class="font-bold">{{ $item->harvestStock->commodity->name ?? '-' }}</span> — {{ $item->qty_kg }} Kg | Petani: {{ $item->harvestStock->farmer->name ?? '-' }}</p>
                        @endforeach
                    </div>
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-1">
                        <p class="font-bold text-slate-800 uppercase">🚚 Pengiriman & Kurir</p>
                        @if($shipment)
                            <p>Kurir: <span class="font-bold">{{ $shipment->driver->name ?? 'Belum Ditugaskan' }}</span></p>
                            <p>Karung: <span class="font-bold">{{ $shipment->bags->count() }} Karung</span> ({{ $shipment->bags->sum('weight_pickup_kg') }} Kg)</p>
                        @else
                            <p class="text-slate-400 italic">Pengiriman belum dibuat.</p>
                        @endif
                    </div>
                </div>

                <!-- Timeline -->
                @if($shipment && $shipment->logs->count() > 0)
                    <div class="space-y-2 pt-2">
                        <p class="text-xs font-extrabold text-slate-900 uppercase">📍 Timeline Perjalanan</p>
                        <div class="border-l-2 border-indigo-200 ml-3 space-y-2 pl-4 py-1">
                            @foreach($shipment->logs as $log)
                                <div class="bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-xs flex justify-between items-center">
                                    <div>
                                        <span class="font-extrabold uppercase text-[10px] text-indigo-700">{{ $log->status }}</span>
                                        <p class="text-slate-700 mt-0.5">{{ $log->notes ?? '-' }}</p>
                                    </div>
                                    <span class="text-[10px] text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center border border-slate-200 text-slate-400 text-sm">
                Belum ada riwayat pesanan.
            </div>
        @endforelse
    </div>
</div>
@endsection

