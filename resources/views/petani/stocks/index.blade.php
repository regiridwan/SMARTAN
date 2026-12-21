@extends('dashboard')
@section('content')
<div class="space-y-6">
    <!-- Form Tambah Stok -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h2 class="text-lg font-bold text-gray-900 mb-1">Tambah Stok Panen Baru</h2>
        <p class="text-xs text-gray-500 mb-4">Input hasil panen kebun Anda agar dapat dilihat dan dipesan oleh pengepul.</p>

        <form action="{{ route('petani.stocks.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Komoditas</label>
                <select name="commodity_id" required class="w-full border rounded-xl px-3 py-2 text-sm bg-white">
                    @foreach($commodities as $c)
                        <option value="{{ $c->id }}">{{ $c->name }} (Toleransi Susut: {{ $c->shrinkage_tolerance_pct }}%)</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Jumlah (Kg)</label>
                <input type="number" step="0.1" name="total_qty_kg" placeholder="Contoh: 500" required class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Harga Dasar (Rp/Kg)</label>
                <input type="number" name="price_per_kg" placeholder="Contoh: 12000" required class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Panen</label>
                <input type="date" name="harvest_date" value="{{ date('Y-m-d') }}" required class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi Kebun</label>
                <input type="text" name="location" placeholder="Contoh: Kebun Blok A" required class="w-full border rounded-xl px-3 py-2 text-sm">
            </div>
            <div class="sm:col-span-2 md:col-span-5 flex justify-end">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition shadow-md active:scale-95">
                    Simpan Stok Panen
                </button>
            </div>
        </form>
    </div>

    <!-- Daftar Stok Saya -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Daftar Stok Panen Saya</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @forelse($stocks as $stock)
                <div class="border rounded-2xl p-5 bg-gray-50 flex flex-col justify-between space-y-4">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <span class="font-bold text-base text-gray-900">{{ $stock->commodity->name }}</span>
                            <span class="text-xs px-2.5 py-1 rounded font-bold {{ $stock->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-gray-200 text-gray-700' }}">
                                {{ $stock->is_active ? 'AKTIF' : 'NON-AKTIF' }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-600">Sisa Stok: <span class="font-extrabold text-emerald-700">{{ $stock->total_qty_kg }} Kg</span></p>
                        <p class="text-xs text-gray-600">Harga: Rp {{ number_format($stock->priceTiers->first()?->price_per_kg ?? 0, 0, ',', '.') }} / Kg</p>
                        <p class="text-xs text-gray-500 mt-1">Lokasi: {{ $stock->location }} (Panen: {{ $stock->harvest_date }})</p>
                    </div>
                    <form action="{{ route('petani.stocks.toggle', $stock) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full bg-white border border-gray-300 hover:bg-gray-100 text-gray-700 font-bold py-2 rounded-xl text-xs transition">
                            {{ $stock->is_active ? 'Non-aktifkan' : 'Aktifkan' }}
                        </button>
                    </form>
                </div>
            @empty
                <div class="col-span-3 text-center py-8 text-gray-400 text-sm">Belum ada stok panen yang diinput.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
