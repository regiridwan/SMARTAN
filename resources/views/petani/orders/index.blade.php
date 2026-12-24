@extends('dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Ringkasan Cepat -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Order Masuk</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $orders->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu Konfirmasi</p>
                <p class="mt-1 text-2xl font-extrabold text-amber-600">{{ $orders->where('status', 'PENDING')->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Siap Bagging & Pickup</p>
                <p class="mt-1 text-2xl font-extrabold text-blue-600">{{ $orders->where('status', 'CONFIRMED')->count() }}
                </p>
            </div>
        </div>

        <!-- Daftar Order -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <div class="mb-6">
                <h1 class="text-xl font-extrabold text-slate-900">Daftar Order Masuk & Permintaan Pickup</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Terima order dari pengepul, buat Bagging (krat/karung), dan kirim permintaan penjemputan ke pengantar.
                </p>
            </div>

            <div class="space-y-5">
                @forelse($orders as $order)
                    @php
                        $statusBadge = match ($order->status) {
                            'PENDING' => 'bg-amber-100 text-amber-800',
                            'CONFIRMED' => 'bg-blue-100 text-blue-800',
                            'REJECTED', 'CANCELLED' => 'bg-red-100 text-red-700',
                            default => 'bg-emerald-100 text-emerald-800',
                        };
                    @endphp
                    <div class="border border-slate-200 rounded-2xl p-6 bg-slate-50 space-y-4">
                        <!-- Header Order -->
                        <div
                            class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 border-b border-slate-200 pb-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-base text-slate-900">Order
                                        #{{ substr($order->id, 0, 8) }}</span>
                                    <span
                                        class="{{ $statusBadge }} text-xs px-2.5 py-0.5 rounded-full font-bold uppercase">
                                        {{ $order->status }}
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1">
                                    Pengepul: <span
                                        class="font-semibold text-slate-800">{{ $order->buyer->name ?? '-' }}</span>
                                    ({{ $order->store_name ?? '-' }})
                                </p>
                            </div>
                            <div class="text-left md:text-right">
                                <p class="text-sm font-extrabold text-emerald-700">
                                    Total: Rp {{ number_format($order->total_amount ?? 0, 0, ',', '.') }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Escrow: Rp {{ number_format($order->escrow_amount ?? 0, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <!-- Detail Items -->
                        <div class="text-xs text-slate-700 space-y-1.5 bg-white rounded-xl p-3.5 border border-slate-200">
                            <p class="font-bold text-slate-800 uppercase tracking-wider text-[11px] mb-1">Detail Komoditas:
                            </p>
                            @foreach ($order->items as $item)
                                <p>
                                    • <span
                                        class="font-bold text-slate-900">{{ $item->harvestStock->commodity->name ?? 'Komoditas' }}</span>
                                    — Qty: <span class="font-bold text-emerald-700">{{ $item->qty_kg }} Kg</span>
                                    (@ Rp {{ number_format($item->price_per_kg ?? 0, 0, ',', '.') }}/Kg)
                                </p>
                            @endforeach
                        </div>

                        <!-- Aksi Berdasarkan Status -->
                        @if ($order->status === 'PENDING')
                            <div class="flex flex-wrap gap-3 pt-1">
                                <form action="{{ route('petani.orders.respond', $order) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="action" value="accept">
                                    <button type="submit"
                                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                                        Terima Order
                                    </button>
                                </form>
                                <form action="{{ route('petani.orders.respond', $order) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menolak order #{{ substr($order->id, 0, 8) }}?')">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <button type="submit"
                                        class="bg-red-100 hover:bg-red-200 text-red-700 font-bold px-5 py-2.5 rounded-xl text-xs transition">
                                        Tolak Order
                                    </button>
                                </form>
                            </div>
                        @elseif($order->status === 'CONFIRMED')
                            <!-- Form Buat Bagging & Request Pickup -->
                            <form action="{{ route('petani.orders.pickup', $order) }}" method="POST"
                                class="bg-white p-4 rounded-xl border border-slate-200 space-y-3">
                                @csrf
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-slate-800">Buat Bagging (Pembagian Karung/Krat):</p>
                                    <button type="button" onclick="addBagInput('{{ $order->id }}')"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-700 hover:underline">
                                        + Tambah Karung
                                    </button>
                                </div>
                                <div id="bag-inputs-{{ $order->id }}" class="space-y-2">
                                    <div class="flex gap-2 items-center">
                                        <input type="number" step="0.1" min="0.1" name="bags[]"
                                            value="{{ $order->items->sum('qty_kg') }}" placeholder="Berat Karung 1 (Kg)"
                                            required
                                            class="border border-slate-300 rounded-xl px-3.5 py-2 text-xs w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition shadow-sm">
                                    Kirim Permintaan Penjemputan ke Distribusi
                                </button>
                            </form>
                        @else
                            <div
                                class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-2.5 rounded-xl text-xs font-semibold">
                                Status Order: <span class="font-bold uppercase">{{ $order->status }}</span> (Sudah diproses
                                / dalam penjemputan atau pengiriman).
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="text-center py-12 text-slate-400 text-sm">
                        Belum ada order masuk dari pengepul.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function addBagInput(orderId) {
            const container = document.getElementById('bag-inputs-' + orderId);
            const count = container.children.length + 1;
            const row = document.createElement('div');
            row.className = 'flex gap-2 items-center';
            row.innerHTML = `
                <input type="number" step="0.1" min="0.1" name="bags[]"
                    placeholder="Berat Karung ${count} (Kg)" required
                    class="border border-slate-300 rounded-xl px-3.5 py-2 text-xs w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button type="button" onclick="this.parentElement.remove()"
                    class="px-3 py-2 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 rounded-xl transition">
                    Hapus
                </button>
            `;
            container.appendChild(row);
        }
    </script>
@endsection
