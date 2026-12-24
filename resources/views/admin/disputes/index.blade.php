@extends('dashboard')

@section('content')
    <!-- Header & Jumlah Sengketa Aktif -->
    <div
        class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Manajemen Sengketa (Disputes)</h1>
            <p class="text-xs text-slate-500 mt-1">
                Putuskan sengketa transaksi akibat susut bobot berlebih atau barang ditolak (REJECTED).
            </p>
        </div>
        <div class="flex items-center space-x-2">
            <span class="px-3.5 py-2 rounded-xl text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                Menunggu Keputusan: {{ $disputes->where('status', 'PENDING')->count() }}
            </span>
        </div>
    </div>

    <!-- Daftar Sengketa -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        @forelse($disputes as $dispute)
            <div
                class="border border-slate-200 rounded-2xl p-5 bg-slate-50 flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
                <div class="space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sm text-slate-900">
                            Order #{{ substr($dispute->order_id, 0, 8) }}
                        </span>
                        @php
                            $badgeClass =
                                $dispute->status === 'PENDING'
                                    ? 'bg-red-100 text-red-800'
                                    : 'bg-emerald-100 text-emerald-800';
                        @endphp
                        <span class="{{ $badgeClass }} text-xs px-2.5 py-0.5 rounded-full font-bold uppercase">
                            {{ $dispute->status }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-600">
                        Alasan: <span class="font-semibold text-red-600">{{ $dispute->reason }}</span>
                    </p>
                    <p class="text-xs text-slate-500">
                        Pengepul: <span class="font-medium text-slate-700">{{ $dispute->order->buyer->name ?? '-' }}</span>
                        | Total Escrow: <span class="font-bold text-slate-900">Rp
                            {{ number_format($dispute->order->escrow_amount ?? 0, 0, ',', '.') }}</span>
                    </p>
                </div>

                @if ($dispute->status === 'PENDING')
                    <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menyimpan keputusan sengketa ini?')"
                        class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                        @csrf
                        <input type="text" name="admin_notes" placeholder="Catatan keputusan admin..." required
                            class="border border-slate-300 bg-white rounded-xl px-3.5 py-2.5 text-xs w-full sm:w-64 focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <button type="submit" name="decision" value="refund"
                            class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shadow-sm">
                            Refund Pengepul
                        </button>
                        <button type="submit" name="decision" value="release"
                            class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2.5 rounded-xl text-xs transition whitespace-nowrap shadow-sm">
                            Cairkan Petani
                        </button>
                    </form>
                @else
                    <div class="text-left lg:text-right">
                        <span
                            class="text-xs text-emerald-700 font-bold bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200 inline-block">
                            RESOLVED: {{ $dispute->resolution_notes ?? '-' }}
                        </span>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-12 text-slate-400 text-sm">
                Tidak ada sengketa transaksi yang aktif.
            </div>
        @endforelse
    </div>
    </div>
@endsection
