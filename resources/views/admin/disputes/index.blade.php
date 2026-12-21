@extends('dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Manajemen Sengketa (Disputes)</h1>
        <p class="text-xs text-gray-500 mb-6">Putuskan sengketa transaksi akibat susut bobot berlebih atau barang ditolak (REJECTED).</p>

        <div class="space-y-4">
            @forelse($disputess as $dispute)
                <div class="border rounded-2xl p-5 bg-gray-50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="font-bold text-sm text-gray-900">Order #{{ substr($dispute->order_id, 0, 8) }}</span>
                            <span class="bg-red-100 text-red-800 text-xs px-2.5 py-0.5 rounded font-bold uppercase">{{ $dispute->status }}</span>
                        </div>
                        <p class="text-xs text-gray-600">Alasan: <span class="font-medium text-red-600">{{ $dispute->reason }}</span></p>
                        <p class="text-xs text-gray-500">Pengepul: {{ $dispute->order->buyer->name ?? '-' }} | Total Escrow: Rp {{ number_format($dispute->order->escrow_amount, 0, ',', '.') }}</p>
                    </div>

                    @if($dispute->status === 'PENDING')
                        <form action="{{ route('admin.disputes.resolve', $dispute) }}" method="POST" class="flex flex-col sm:flex-row gap-2 w-full md:w-auto">
                            @csrf
                            <input type="text" name="admin_notes" placeholder="Catatan keputusan admin..." required class="border rounded-xl px-3 py-2 text-xs w-full md:w-64">
                            <button type="submit" name="decision" value="refund" class="bg-amber-600 hover:bg-amber-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition">Refund Pengepul</button>
                            <button type="submit" name="decision" value="release" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs transition">Cairkan Petani</button>
                        </form>
                    @else
                        <div class="text-right">
                            <span class="text-xs text-emerald-700 font-bold bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">RESOLVED: {{ $dispute->resolution_notes }}</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-8 text-gray-400 text-sm">Tidak ada sengketa transaksi yang aktif.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
