@extends('dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Receiving V2 & Quality Control (QC) Pengepul</h1>
        <p class="text-xs text-gray-500 mb-6">Pindai / input berat akhir kedatangan karung/krat, tentukan kondisi (GOOD/DAMAGED/REJECTED), dan sistem akan menghitung susut bobot secara otomatis.</p>

        <div class="space-y-6">
            @forelse($orders as $order)
                <div class="border rounded-2xl p-6 bg-gray-50 space-y-4">
                    <div class="flex justify-between items-center border-b pb-3">
                        <div>
                            <span class="font-bold text-base text-gray-900">Order #{{ substr($order->id, 0, 8) }}</span>
                            <span class="ml-2 bg-purple-100 text-purple-800 text-xs px-2.5 py-0.5 rounded font-bold uppercase">ARRIVED (Siap QC)</span>
                        </div>
                        <p class="text-xs text-gray-600">Total Berat Pickup: <span class="font-bold">{{ $order->shipment->bags->sum('weight_pickup_kg') }} Kg</span></p>
                    </div>

                    <!-- Form QC & Receiving -->
                    <form action="{{ route('pengepul.qc.store', $order) }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-3">
                            <p class="text-xs font-bold text-gray-800">Verifikasi Per Karung / Krat:</p>
                            @foreach($order->shipment->bags as $i => $bag)
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-white p-4 rounded-xl border text-xs items-center">
                                    <div>
                                        <p class="font-bold text-gray-800">Karung #{{ $i + 1 }} (QR: {{ $bag->qr_code }})</p>
                                        <p class="text-gray-500">Berat Pickup: {{ $bag->weight_pickup_kg }} Kg</p>
                                    </div>
                                    <div>
                                        <input type="hidden" name="bags[{{ $i }}][bag_id]" value="{{ $bag->id }}">
                                        <label class="block font-semibold text-gray-700 mb-1">Berat Akhir (Kg)</label>
                                        <input type="number" step="0.1" name="bags[{{ $i }}][weight_buyer_kg]" value="{{ $bag->weight_pickup_kg }}" required class="border rounded-xl px-3 py-1.5 w-full">
                                    </div>
                                    <div>
                                        <label class="block font-semibold text-gray-700 mb-1">Kondisi Barang</label>
                                        <select name="bags[{{ $i }}][condition]" required class="border rounded-xl px-3 py-1.5 w-full bg-white">
                                            <option value="GOOD">GOOD (Baik)</option>
                                            <option value="DAMAGED">DAMAGED (Rusak)</option>
                                            <option value="REJECTED">REJECTED (Ditolak)</option>
                                        </select>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl text-sm transition shadow">
                            ⚖️ Selesaikan QC & Proses Pencairan / Dispute Otomatis
                        </button>
                    </form>
                </div>
            @empty
                <div class="text-center py-8 text-gray-400 text-sm">Tidak ada pesanan yang berstatus ARRIVED untuk dilakukan QC.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
