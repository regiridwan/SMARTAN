@extends('dashboard')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm flex justify-between items-center">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Monitoring & Tracking Pengiriman</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau pesanan dan logistik real-time.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($stats['total'] ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Dalam Pengiriman</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ number_format($stats['shipping'] ?? 0) }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Selesai</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ number_format($stats['completed'] ?? 0) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <form method="GET" action="{{ route('admin.monitoring.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari Order ID / Pengepul / Toko..." class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm outline-none">
            </div>
            <div>
                <select name="status" class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm outline-none">
                    <option value="">Semua Status</option>
                    @foreach(['PENDING', 'CONFIRMED', 'REQUESTED_PICKUP', 'ASSIGNED', 'IN_TRANSIT', 'DELIVERED', 'COMPLETED', 'DISPUTED'] as $st)
                        <option value="{{ $st }}" {{ ($status ?? '') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-3 flex justify-end space-x-3">
                @if(request()->has('search') || request()->has('status'))
                    <a href="{{ route('admin.monitoring.index') }}" class="px-4 py-2 text-xs font-bold rounded-xl border border-slate-300">Reset</a>
                @endif
                <button type="submit" class="px-5 py-2 text-xs font-bold rounded-xl bg-purple-600 text-white">Cari</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-base font-bold text-slate-900">Daftar Transaksi</h2>
            <span class="text-xs text-slate-500">Total: {{ $orders->total() }}</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase">
                        <th class="px-6 py-3">ID</th>
                        <th class="px-6 py-3">Pengepul</th>
                        <th class="px-6 py-3">Komoditas</th>
                        <th class="px-6 py-3">Driver</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Total</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($orders as $o)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-mono font-bold">#{{ substr($o->id, 0, 8) }}</td>
                            <td class="px-6 py-4 font-bold">{{ $o->buyer->name ?? '-' }}<br><span class="text-xs font-normal text-slate-500">{{ $o->store_name }}</span></td>
                            <td class="px-6 py-4">
                                @foreach($o->items as $item)
                                    <div class="text-xs font-bold">{{ $item->harvestStock->commodity->name ?? '-' }} ({{ $item->quantity_kg }}Kg)</div>
                                @endforeach
                            </td>
                            <td class="px-6 py-4 text-xs font-bold">{{ $o->shipment->driver->name ?? '-' }}</td>
                            <td class="px-6 py-4"><span class="px-2 py-0.5 text-xs font-bold rounded-full bg-slate-100">{{ $o->status }}</span></td>
                            <td class="px-6 py-4 text-right font-bold">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center"><a href="{{ route('admin.monitoring.show', $o) }}" class="px-3 py-1.5 text-xs font-bold rounded-xl bg-purple-50 text-purple-700">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-12 text-center text-slate-400">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">{{ $orders->links() }}</div>
        @endif
    </div>
</div>
@endsection