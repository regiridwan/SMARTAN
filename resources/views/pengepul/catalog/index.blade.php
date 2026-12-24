@extends('dashboard')

@section('content')
    <div class="space-y-6">
        <!-- Alert Sukses / Error khusus view ini dihapus karena sudah ditampilkan global di layout dashboard.blade.php -->

        <!-- Header Ringkasan & Filter -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h1 class="text-xl font-extrabold text-slate-900 mb-1">Katalog Stok Panen (Petani Terverifikasi)</h1>
            <p class="text-xs text-slate-500 mb-6">Pilih komoditas hasil panen yang telah disetujui Admin. Klik tombol
                <strong>Pesan</strong> untuk mengisi form pemesanan dan melihat estimasi ongkir.</p>

            <!-- Form Pencarian & Filter Komoditas -->
            <form method="GET" action="{{ route('pengepul.catalog.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Cari Komoditas / Petani</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cth: Tomat / Budi..."
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Filter Komoditas</label>
                    <select name="commodity_id"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-amber-500">
                        <option value="">-- Semua Komoditas --</option>
                        @foreach ($commodities as $commodity)
                            <option value="{{ $commodity->id }}"
                                {{ request('commodity_id') == $commodity->id ? 'selected' : '' }}>
                                {{ $commodity->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-end space-x-2">
                    <button type="submit"
                        class="flex-1 bg-amber-600 hover:bg-amber-700 text-white font-bold py-2 px-4 rounded-xl text-xs transition shadow-sm">
                        Filter Katalog
                    </button>
                    <a href="{{ route('pengepul.catalog.index') }}"
                        class="bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-2 px-3 rounded-xl text-xs transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Grid Kartu Stok Panen (Box Bersih Saja) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($stocks as $stock)
                @php
                    $firstPrice = $stock->priceTiers->first()?->price_per_kg ?? 0;
                    $farmerName = $stock->farmer->name ?? 'Petani';
                    $farmName = $stock->farmer->farmerProfile->farm_name ?? 'Kebun Petani';
                    $farmAddress = $stock->farmer->farmerProfile->address ?? ($stock->location ?? 'Lokasi Kebun');
                @endphp
                <div
                    class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between space-y-5 hover:shadow-md transition">
                    <div class="space-y-3">
                        <div class="flex justify-between items-start gap-2">
                            <span
                                class="font-extrabold text-base text-slate-900">{{ $stock->commodity->name ?? '-' }}</span>
                            <span
                                class="bg-emerald-100 text-emerald-800 text-[10px] font-extrabold px-2.5 py-1 rounded-full uppercase tracking-wider shrink-0">
                                TERSEDIA • DISETUJUI ADMIN
                            </span>
                        </div>

                        <div class="bg-slate-50 rounded-xl p-3 space-y-1.5 border border-slate-100 text-xs">
                            <p class="text-slate-600 font-semibold">Petani: <span
                                    class="text-slate-900 font-bold">{{ $farmerName }}</span></p>
                            <p class="text-slate-600">Kebun: <span class="text-slate-800 font-medium">{{ $farmName }}
                                    ({{ $farmAddress }})</span></p>
                            <p class="text-slate-600">Tanggal Tanam: <span
                                    class="text-slate-800 font-medium">{{ $stock->planting_date ? \Carbon\Carbon::parse($stock->planting_date)->format('d M Y') : '-' }}</span>
                            </p>
                            <p class="text-slate-600">Estimasi Panen: <span
                                    class="text-slate-800 font-medium">{{ $stock->harvest_date ? \Carbon\Carbon::parse($stock->harvest_date)->format('d M Y') : '-' }}</span>
                            </p>
                        </div>

                        <div class="flex justify-between items-center pt-1">
                            <div>
                                <p class="text-[10px] font-semibold text-slate-400 uppercase">Sisa Stok</p>
                                <p class="text-sm font-black text-emerald-700">
                                    {{ number_format($stock->available_qty_kg, 1, ',', '.') }} Kg</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-semibold text-slate-400 uppercase">Harga Satuan</p>
                                <p class="text-sm font-black text-slate-900">Rp
                                    {{ number_format($firstPrice, 0, ',', '.') }} / Kg</p>
                            </div>
                        </div>
                    </div>

                    <button type="button"
                        onclick="openOrderModal({
                        name: @js($stock->commodity->name ?? '-'),
                        farmer: @js($farmerName),
                        price: {{ (float) $firstPrice }},
                        available: {{ (float) $stock->available_qty_kg }},
                        orderUrl: @js(route('pengepul.catalog.order', $stock->id))
                    })"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-sm">
                        Pesan
                    </button>
                </div>
            @empty
                <div
                    class="col-span-full bg-white rounded-2xl p-12 text-center border border-slate-200 shadow-sm space-y-2">
                    <h3 class="text-base font-bold text-slate-800">Belum Ada Stok Panen Tersedia</h3>
                    <p class="text-xs text-slate-500">Belum ada stok panen dari petani yang disetujui Admin atau stok telah
                        habis terjual.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Modal Form Pemesanan Lengkap -->
    <div id="orderModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-xl border border-slate-200 max-h-[92vh] overflow-y-auto">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Form Pemesanan Stok Panen</h2>
                    <p id="modalSubtitle" class="text-xs text-slate-500"></p>
                </div>
                <button type="button" onclick="closeOrderModal()"
                    class="text-slate-400 hover:text-slate-600 text-xl font-bold leading-none">&times;</button>
            </div>

            <form id="orderForm" method="POST" action="" class="p-6 space-y-4">
                @csrf

                <!-- Ringkasan Produk -->
                <div
                    class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 flex justify-between items-center text-xs">
                    <div>
                        <p class="text-emerald-700 font-semibold">Sisa Stok Tersedia</p>
                        <p id="modalAvailable" class="font-extrabold text-emerald-900"></p>
                    </div>
                    <div class="text-right">
                        <p class="text-emerald-700 font-semibold">Harga Satuan</p>
                        <p id="modalPrice" class="font-extrabold text-emerald-900"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Pesan (Kg)</label>
                    <input type="number" step="0.1" min="0.1" id="orderQty" name="qty_kg" value="1"
                        required oninput="recalculateTotals(); estimateShipping();"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Toko / Usaha</label>
                    <input type="text" name="store_name" value="{{ old('store_name') }}" required
                        placeholder="Contoh: Toko Sayur Berkah"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Toko (Pilih Wilayah)</label>
                    <select id="orderRegion" name="region_id" required onchange="estimateShipping()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="">-- Pilih Kota / Kecamatan Tujuan --</option>
                        @foreach ($regions ?? [] as $region)
                            <option value="{{ $region->id }}">
                                {{ $region->label ?? $region->city . ', ' . $region->province }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Detail Alamat Lengkap</label>
                    <textarea name="delivery_address" rows="2" required placeholder="Jalan, No, RT/RW, patokan lokasi..."
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('delivery_address', auth()->user()->address ?? '') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP Pengepul</label>
                        <input type="text" name="buyer_phone"
                            value="{{ old('buyer_phone', auth()->user()->phone ?? '') }}" required
                            placeholder="08xxxxxxxxxx"
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Pengepul</label>
                        <input type="email" name="buyer_email"
                            value="{{ old('buyer_email', auth()->user()->email ?? '') }}" required
                            class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan (Opsional)</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                        placeholder="Contoh: Harap dikemas rapi..."
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <!-- Rincian Biaya -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-2 text-xs">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal Barang</span>
                        <span id="subtotalText" class="font-semibold text-slate-900">Rp 0</span>
                    </div>
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Estimasi Ongkir <span id="courierLabel" class="text-[10px] text-slate-400"></span></span>
                        <div class="flex items-center gap-2">
                            <span id="shippingText" class="font-semibold text-slate-900">Rp 0</span>
                            <button type="button" onclick="estimateShipping()"
                                class="text-[10px] font-bold text-amber-600 hover:underline">Cek</button>
                        </div>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200 text-sm font-black text-slate-900">
                        <span>Total Pembayaran</span>
                        <span id="totalText" class="text-emerald-700">Rp 0</span>
                    </div>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeOrderModal()"
                        class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold py-2.5 rounded-xl text-xs transition">
                        Batal
                    </button>
                    <button type="submit"
                        class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 rounded-xl text-xs transition shadow-sm">
                        Konfirmasi & Checkout
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentPrice = 0;
        let currentShipping = 0;

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
        }

        function openOrderModal(data) {
            currentPrice = Number(data.price) || 0;
            currentShipping = 0;

            document.getElementById('orderForm').action = data.orderUrl;
            document.getElementById('modalSubtitle').textContent = data.name + ' • Petani: ' + data.farmer;
            document.getElementById('modalAvailable').textContent = data.available.toLocaleString('id-ID') + ' Kg';
            document.getElementById('modalPrice').textContent = formatRupiah(currentPrice) + ' / Kg';

            const qtyInput = document.getElementById('orderQty');
            qtyInput.value = 1;
            qtyInput.max = data.available;

            document.getElementById('courierLabel').textContent = '';
            recalculateTotals();

            const modal = document.getElementById('orderModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeOrderModal() {
            const modal = document.getElementById('orderModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function recalculateTotals() {
            const qty = parseFloat(document.getElementById('orderQty').value) || 0;
            const subtotal = qty * currentPrice;
            document.getElementById('subtotalText').textContent = formatRupiah(subtotal);
            document.getElementById('shippingText').textContent = formatRupiah(currentShipping);
            document.getElementById('totalText').textContent = formatRupiah(subtotal + currentShipping);
        }

        async function estimateShipping() {
            const regionId = document.getElementById('orderRegion').value;
            const qty = parseFloat(document.getElementById('orderQty').value) || 1;
            if (!regionId) {
                currentShipping = 0;
                recalculateTotals();
                return;
            }

            document.getElementById('courierLabel').textContent = '(menghitung...)';
            try {
                const res = await fetch(@json(route('pengepul.shipping.estimate')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({
                        region_id: regionId,
                        qty_kg: qty
                    }),
                });
                const data = await res.json();
                currentShipping = Number(data.cost ?? data.shipping_cost ?? 0);
                const label = data.service ? `(${data.courier ?? ''} ${data.service})` : (data.is_fallback ?
                    '(estimasi lokal)' : '');
                document.getElementById('courierLabel').textContent = label;
            } catch (e) {
                currentShipping = Math.ceil(qty) * 2000;
                document.getElementById('courierLabel').textContent = '(estimasi lokal)';
            }
            recalculateTotals();
        }
    </script>
@endsection
