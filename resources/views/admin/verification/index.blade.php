@extends('dashboard')

@section('content')
    <!-- Header & Filter Status -->
    <div
        class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900">Manajemen Verifikasi Akun (KYC)</h1>
            <p class="text-xs text-slate-500 mt-1">
                Setujui atau tolak pendaftaran petani, pengantar, dan pengepul sebelum mereka dapat mengakses fitur
                transaksi.
            </p>
        </div>

        <!-- Tab Filter Status -->
        <div class="flex items-center space-x-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.verification.index', ['status' => 'pending']) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ ($status ?? 'pending') === 'pending' ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Menunggu ACC
            </a>
            <a href="{{ route('admin.verification.index', ['status' => 'verified']) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ ($status ?? 'pending') === 'verified' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Terverifikasi
            </a>
            <a href="{{ route('admin.verification.index', ['status' => 'all']) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ ($status ?? 'pending') === 'all' ? 'bg-purple-100 text-purple-800 border border-purple-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua
            </a>
        </div>
    </div>

    <!-- Ringkasan Cepat -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Filter Aktif</p>
            <p class="mt-1 text-lg font-extrabold text-slate-900 uppercase">
                {{ match ($status ?? 'pending') {
                    'verified' => 'Terverifikasi',
                    'all' => 'Semua Akun',
                    default => 'Menunggu ACC',
                } }}
            </p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Data Ditampilkan</p>
            <p class="mt-1 text-lg font-extrabold text-purple-700">{{ $users->count() }} akun</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Sesuai Filter</p>
            <p class="mt-1 text-lg font-extrabold text-emerald-600">
                {{ method_exists($users, 'total') ? $users->total() : $users->count() }} akun
            </p>
        </div>
    </div>

    <!-- Tabel Daftar Akun -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 uppercase text-xs font-semibold text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Pengguna</th>
                        <th class="px-6 py-3.5">Role</th>
                        <th class="px-6 py-3.5">Kontak</th>
                        <th class="px-6 py-3.5">Status Akun</th>
                        <th class="px-6 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($users as $user)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-900">{{ $user->name }}</p>
                                <p class="text-xs text-slate-500">{{ $user->username ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $roleClass = match ($user->role) {
                                        'petani' => 'bg-emerald-100 text-emerald-800',
                                        'pengantar' => 'bg-blue-100 text-blue-800',
                                        'pengepul' => 'bg-amber-100 text-amber-800',
                                        default => 'bg-slate-100 text-slate-800',
                                    };
                                @endphp
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase {{ $roleClass }}">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">
                                <p class="font-medium text-slate-700">{{ $user->email }}</p>
                                <p class="text-slate-400">{{ $user->phone ?? '-' }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->is_verified)
                                    <span
                                        class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded-full font-bold">
                                        VERIFIED
                                    </span>
                                @elseif(!$user->is_active)
                                    <span class="bg-red-100 text-red-700 text-xs px-2.5 py-1 rounded-full font-bold">
                                        DITOLAK
                                    </span>
                                @else
                                    <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-bold">
                                        PENDING
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    @if (!$user->is_verified)
                                        <form action="{{ route('admin.verification.approve', $user) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition">
                                                ACC
                                            </button>
                                        </form>
                                    @endif

                                    @if ($user->is_active)
                                        <form action="{{ route('admin.verification.reject', $user) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak/menonaktifkan akun {{ $user->name }}?')">
                                            @csrf
                                            <button type="submit"
                                                class="bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-xl text-xs font-bold transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 font-medium">Nonaktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-slate-400">
                                Tidak ada data pengguna pada status ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if (method_exists($users, 'hasPages') && $users->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50">
                {{ $users->appends(['status' => $status])->links() }}
            </div>
        @endif
    </div>
    </div>
@endsection
