@extends('dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Header Halaman -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
            <h1 class="text-xl font-extrabold text-slate-900">Manajemen Approval Stok & Harga Panen</h1>
            <p class="text-xs text-slate-500 mt-1">Periksa, setujui, atau tolak pengajuan stok hasil panen dari petani beserta penetapan harga final.</p>
        </div>

        <!-- Ringkasan Cepat -->
        @php
            $allStocks = \App\Models\HarvestStock::all();
            $totalPending = $allStocks->where('approval_status', 'pending')->count();
            $totalApproved = $allStocks->where('approval_status', 'approved')->count();
            $totalRejected = $allStocks->where('approval_status', 'rejected')->count();
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Menunggu ACC</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totalPending }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Disetujui</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totalApproved }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-red-600 uppercase tracking-wider">Ditolak</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $totalRejected }}</p>
            </div>
        </div>

        <!-- Tabel Daftar Pengajuan Stok -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-200">
                <h2 class="text-lg font-extrabold text-slate-900">Daftar Pengajuan Stok Panen</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                            <th class="p-4">Petani</th>
                            <th class="p-4">Komoditas</th>
                            <th class="p-4">Jumlah (Kg)</th>
                            <th class="p-4">Tgl Tanam / Panen</th>
                            <th class="p-4">Harga Pengajuan</th>
                            <th class="p-4">Status Approval</th>
                            <th class="p-4 text-center">Aksi / Keputusan Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs text-slate-700">
                        @forelse($stocks as $stock)
                            @php
                                $status = $stock->approval_status ?? 'pending';
                                $farmerName = $stock->farmer?->name ?? 'Petani';
                                $price = $stock->priceTiers->first()?->price_per_kg ?? 0;
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 font-bold text-slate-900">{{ $farmerName }}</td>
                                <td class="p-4 font-bold text-slate-900">{{ $stock->commodity->name ?? '-' }}</td>
                                <td class="p-4 font-extrabold text-emerald-700">{{ number_format($stock->total_qty_kg, 1, ',', '.') }} Kg</td>
                                <td class="p-4 text-slate-600">Tanam: {{ $stock->planting_date ?? '-' }}<br>Panen: {{ $stock->harvest_date }}</td>
                                <td class="p-4 font-bold text-slate-900">Rp {{ number_format($price, 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ strtoupper($status) }}
                                    </span>
                                </td>
                                <td class="p-4 space-y-2">
                                    <form action="{{ route('admin.stock-approvals.approve', $stock) }}" method="POST" class="space-y-1 bg-emerald-50 p-2 rounded-xl border border-emerald-100">
                                        @csrf @method('PATCH')
                                        <div class="flex space-x-1">
                                            <input type="number" name="approved_price" placeholder="Harga Final" value="{{ $price }}" class="w-24 text-[11px] border rounded px-1.5 py-0.5 bg-white">
                                            <input type="text" name="admin_notes" placeholder="Catatan" class="flex-1 text-[11px] border rounded px-1.5 py-0.5 bg-white">
                                        </div>
                                        <button type="submit" class="w-full bg-emerald-600 text-white font-bold py-1 rounded text-[11px]">ACC</button>
                                    </form>
                                    <form action="{{ route('admin.stock-approvals.reject', $stock) }}" method="POST" class="space-y-1 bg-red-50 p-2 rounded-xl border border-red-100" onsubmit="return confirm('Tolak?')">
                                        @csrf @method('PATCH')
                                        <input type="text" name="admin_notes" placeholder="Alasan tolak wajib..." required class="w-full text-[11px] border rounded px-1.5 py-0.5 bg-white">
                                        <button type="submit" class="w-full bg-red-600 text-white font-bold py-1 rounded text-[11px]">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-10 text-slate-400">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
