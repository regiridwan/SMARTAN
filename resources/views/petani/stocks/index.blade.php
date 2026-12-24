@extends('dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Alert Error Validasi -->
        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-xs font-medium">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Ringkasan Cepat -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Jenis Stok</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">{{ $stocks->count() }}</p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Stok Aktif</p>
                <p class="mt-1 text-2xl font-extrabold text-emerald-600">{{ $stocks->where('status', 'available')->count() }}
                </p>
            </div>
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Berat Tersedia</p>
                <p class="mt-1 text-2xl font-extrabold text-slate-900">
                    {{ number_format($stocks->where('status', 'available')->sum('available_qty_kg'), 1, ',', '.') }} Kg
                </p>
            </div>
        </div>

        <!-- Form Tambah Stok -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-extrabold text-slate-900 mb-1">Tambah Stok Panen Baru</h2>
            <p class="text-xs text-slate-500 mb-5">Input hasil panen kebun Anda agar dapat dilihat dan dipesan oleh
                pengepul.</p>

            <form action="{{ route('petani.stocks.store') }}" method="POST"
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Komoditas</label>
                    <select name="commodity_id" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        @foreach ($commodities as $c)
                            <option value="{{ $c->id }}" {{ old('commodity_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} (Susut: {{ $c->shrinkage_tolerance_pct }}%)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah (Kg)</label>
                    <input type="number" step="0.1" min="0.1" name="total_qty_kg"
                        value="{{ old('total_qty_kg') }}" placeholder="Contoh: 500" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Harga Pengajuan (Rp/Kg)</label>
                    <input type="number" min="100" name="price_per_kg" value="{{ old('price_per_kg') }}"
                        placeholder="Contoh: 12000" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Tanam</label>
                    <input type="date" name="planting_date" value="{{ old('planting_date', date('Y-m-d')) }}" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Panen</label>
                    <input type="date" name="harvest_date" value="{{ old('harvest_date', date('Y-m-d')) }}" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Lokasi Kebun</label>
                    <input type="text" name="location" value="{{ old('location', $farmer->address ?? '') }}"
                        placeholder="Contoh: Kebun Blok A" required
                        class="w-full border border-slate-300 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div class="sm:col-span-2 lg:col-span-6 flex justify-end">
                    <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition shadow-sm active:scale-95">
                        Simpan & Ajukan Stok Panen
                    </button>
                </div>
            </form>
        </div>

        <!-- Daftar Stok Saya -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h2 class="text-lg font-extrabold text-slate-900 mb-4">Daftar Stok Panen Saya</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @forelse($stocks as $stock)
                    @php
                        $isActive = $stock->status === 'available';
                        $approval = $stock->approval_status ?? 'pending';
                    @endphp
                    <div
                        class="border border-slate-200 rounded-2xl p-5 bg-slate-50 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <span
                                    class="font-bold text-base text-slate-900">{{ $stock->commodity->name ?? '-' }}</span>
                                <div class="flex flex-col items-end space-y-1">
                                    <span
                                        class="text-xs px-2.5 py-0.5 rounded-full font-bold {{ $isActive ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $isActive ? 'AKTIF' : 'NON-AKTIF' }}
                                    </span>
                                    @if ($approval === 'pending')
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-amber-100 text-amber-800">
                                            MENUNGGU ACC ADMIN
                                        </span>
                                    @elseif ($approval === 'approved')
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-emerald-100 text-emerald-800">
                                            DISETUJUI
                                        </span>
                                    @elseif ($approval === 'rejected')
                                        <span class="text-[10px] px-2 py-0.5 rounded-full font-extrabold bg-red-100 text-red-800">
                                            DITOLAK
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-xs text-slate-600">
                                Sisa Stok: <span
                                    class="font-extrabold text-emerald-700">{{ $stock->available_qty_kg ?? $stock->total_qty_kg }}
                                    Kg</span>
                            </p>
                            <p class="text-xs text-slate-600">
                                Harga: <span class="font-semibold text-slate-900">Rp
                                    {{ number_format($stock->priceTiers->first()?->price_per_kg ?? 0, 0, ',', '.') }} /
                                    Kg</span>
                            </p>
                            <p class="text-xs text-slate-500 mt-1">
                                Lokasi: {{ $stock->location ?? ($farmer->address ?? '-') }}
                            </p>
                            <p class="text-xs text-slate-500">
                                Tanam: {{ $stock->planting_date ?? '-' }} | Panen: {{ $stock->harvest_date }}
                            </p>
                            @if ($approval === 'rejected' && $stock->admin_notes)
                                <div class="mt-2 p-2 bg-red-50 border border-red-200 rounded-lg text-[11px] text-red-700">
                                    <span class="font-bold">Catatan Admin:</span> {{ $stock->admin_notes }}
                                </div>
                            @endif
                        </div>
                        <form action="{{ route('petani.stocks.toggle', $stock) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="w-full bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-bold py-2 rounded-xl text-xs transition">
                                {{ $isActive ? 'Non-aktifkan' : 'Aktifkan' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="col-span-full text-center py-10 text-slate-400 text-sm">
                        Belum ada stok panen yang diinput.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
