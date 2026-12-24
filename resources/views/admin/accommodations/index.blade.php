@extends('dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Kelola & Verifikasi Kondisi Akomodasi / Armada</h1>
            <p class="text-sm text-slate-600 mt-1">Pusat kendali armada pengangkut hasil panen, status kelayakan jalan, dan kapasitas angkut.</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-semibold text-purple-700 hover:text-purple-800 bg-purple-50 px-4 py-2 rounded-xl transition">
                ← Kembali ke Dashboard Admin
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-600 hover:text-emerald-900 font-bold">×</button>
        </div>
    @endif

    @if($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm font-medium shadow-sm">
            <p class="font-bold mb-1">Terjadi kesalahan validasi:</p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- Grid Utama: Form Tambah & Daftar Akomodasi -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Tambah Akomodasi Baru -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sticky top-24">
                <h2 class="text-lg font-black text-slate-900 mb-4 flex items-center gap-2">
                    <span>➕</span> Tambah Armada Baru
                </h2>
                <form action="{{ route('admin.accommodations.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nama Armada</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Pickup L300 Bandung" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Jenis Kendaraan</label>
                        <input type="text" name="vehicle_type" value="{{ old('vehicle_type') }}" placeholder="Contoh: Pickup, Truk Engkel, Box Pendingin" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Nomor Plat</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="Contoh: D 1234 ABC" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm uppercase font-mono focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Kapasitas (Kg)</label>
                        <input type="number" step="0.01" min="1" name="capacity_kg" value="{{ old('capacity_kg') }}" placeholder="Contoh: 1500" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Kondisi Awal (Opsional)</label>
                        <textarea name="condition_notes" rows="3" placeholder="Kondisi ban, mesin, bak terbuka..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none">{{ old('condition_notes') }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                        Simpan Akomodasi
                    </button>
                </form>
            </div>
        </div>


    <!-- Kartu Ringkasan Cepat -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Armada</p>

        <!-- Daftar Akomodasi & Filter -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-2 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0">
                    <a href="{{ route('admin.accommodations.index', ['search' => request('search')]) }}"
                        class="px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap {{ $status === 'all' ? 'bg-purple-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua
                    </a>
                    <a href="{{ route('admin.accommodations.index', ['condition_status' => 'pending', 'search' => request('search')]) }}"
                        class="px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap {{ $status === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Pending
                    </a>
                    <a href="{{ route('admin.accommodations.index', ['condition_status' => 'verified', 'search' => request('search')]) }}"
                        class="px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap {{ $status === 'verified' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Verified
                    </a>
                    <a href="{{ route('admin.accommodations.index', ['condition_status' => 'maintenance', 'search' => request('search')]) }}"
                        class="px-3.5 py-2 text-xs font-bold rounded-xl whitespace-nowrap {{ $status === 'maintenance' ? 'bg-red-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Maintenance
                    </a>
                </div>
                <form action="{{ route('admin.accommodations.index') }}" method="GET" class="w-full sm:w-72 flex gap-2">
                    <input type="hidden" name="condition_status" value="{{ $status }}">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama / plat nomor..."
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl transition">
                        Cari
                    </button>
                </form>
            </div>

                <p class="text-3xl font-black text-slate-900 mt-1">{{ $summary['total'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold text-xl">🚛</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Layak Jalan (Verified)</p>
                <p class="text-3xl font-black text-emerald-600 mt-1">{{ $summary['verified'] }}</p>
            </div>

            <!-- Tabel Daftar Akomodasi -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                <th class="px-6 py-4">Nama & Jenis Armada</th>
                                <th class="px-6 py-4">Plat Nomor</th>
                                <th class="px-6 py-4">Kapasitas</th>
                                <th class="px-6 py-4">Status Kondisi</th>
                                <th class="px-6 py-4">Catatan & Verifikator</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($accommodations as $item)
                                <tr class="hover:bg-slate-50/75 transition">
                                    <td class="px-6 py-4">
                                        <p class="font-bold text-slate-900">{{ $item->name }}</p>
                                        <p class="text-xs text-slate-500 font-medium mt-0.5">{{ $item->vehicle_type }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-mono font-bold bg-slate-100 text-slate-800 px-2.5 py-1 rounded-lg text-xs">
                                            {{ $item->plate_number }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 font-bold text-slate-800">
                                        {{ number_format($item->capacity_kg, 0, ',', '.') }} Kg
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($item->condition_status === 'verified')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                                ✅ LAYAK JALAN
                                            </span>
                                        @elseif($item->condition_status === 'maintenance')
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                                🔧 MAINTENANCE
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                                ⏳ PERLU CEK
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        <p class="text-slate-700 italic">"{{ $item->condition_notes ?? 'Tidak ada catatan khusus.' }}"</p>
                                        @if($item->verifier)
                                            <p class="text-slate-500 mt-1">Verifikator: <span class="font-semibold text-slate-800">{{ $item->verifier->name }}</span></p>
                                            <p class="text-slate-400 text-[10px]">{{ $item->verified_at?->format('d/m/Y H:i') }}</p>
                                        @else
                                            <p class="text-amber-600 mt-1 font-medium">Belum diverifikasi</p>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right space-y-2">
                                        <!-- Tombol Pemicu Modal Verifikasi -->
                                        <button type="button" onclick="openVerifyModal('{{ $item->id }}', '{{ $item->name }}', '{{ $item->condition_status }}', '{{ addslashes($item->condition_notes) }}')"
                                            class="px-3 py-1.5 bg-purple-50 hover:bg-purple-100 text-purple-700 font-bold rounded-xl text-xs transition inline-block">
                                            Verifikasi
                                        </button>
                                        <!-- Tombol Hapus -->
                                        <form action="{{ route('admin.accommodations.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus akomodasi {{ $item->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl text-xs transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-slate-500 text-sm">
                                        Belum ada data akomodasi / armada yang ditemukan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                <!-- Pagination -->
                @if($accommodations->hasPages())
                    <div class="p-4 border-t border-slate-200">
                        {{ $accommodations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Verifikasi Kondisi Armada -->
<div id="verifyModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-black text-slate-900" id="modalTitle">Verifikasi Kondisi Armada</h3>
            <button type="button" onclick="closeVerifyModal()" class="text-slate-400 hover:text-slate-700 font-bold text-lg">×</button>
        </div>
        <form id="verifyForm" method="POST" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Status Kondisi</label>
                <select name="condition_status" id="modalStatus" required
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    <option value="verified">✅ Layak Jalan (Verified)</option>
                    <option value="maintenance">🔧 Perbaikan (Maintenance)</option>
                    <option value="pending">⏳ Perlu Cek (Pending)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase mb-1">Catatan Verifikasi / Inspeksi</label>
                <textarea name="condition_notes" id="modalNotes" rows="3" placeholder="Tuliskan catatan kondisi fisik kendaraan..."
                    class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-purple-500 focus:outline-none"></textarea>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="button" onclick="closeVerifyModal()"
                    class="w-1/2 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm transition">
                    Batal
                </button>
                <button type="submit"
                    class="w-1/2 py-3 bg-purple-600 hover:bg-purple-700 text-white font-bold rounded-xl text-sm shadow-sm transition">
                    Simpan Verifikasi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openVerifyModal(id, name, currentStatus, currentNotes) {
        const modal = document.getElementById('verifyModal');
        const form = document.getElementById('verifyForm');
        const title = document.getElementById('modalTitle');
        const statusSelect = document.getElementById('modalStatus');
        const notesTextarea = document.getElementById('modalNotes');

        form.action = `/admin/accommodations/${id}/verify`;
        title.innerText = `Verifikasi: ${name}`;
        statusSelect.value = currentStatus;
        notesTextarea.value = currentNotes !== 'null' ? currentNotes : '';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVerifyModal() {
        const modal = document.getElementById('verifyModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    }
</script>
@endsection

                    </table>
                </div>

            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl">✅</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Perlu Cek (Pending)</p>
                <p class="text-3xl font-black text-amber-600 mt-1">{{ $summary['pending'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl">⏳</div>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Maintenance</p>
                <p class="text-3xl font-black text-red-600 mt-1">{{ $summary['maintenance'] }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold text-xl">🔧</div>
        </div>
    </div>
