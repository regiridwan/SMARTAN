@extends('dashboard')

@section('content')
    <!-- Header -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <h1 class="text-xl font-extrabold text-slate-900">Dashboard Master Admin</h1>
        <p class="text-xs text-slate-500 mt-1">
            Ringkasan statistik real-time, antrian verifikasi akun (KYC), monitoring transaksi, dan pusat sengketa.
        </p>
    </div>

    <!-- Kartu Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Menunggu Verifikasi</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $stats['pending_users'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">Terverifikasi: {{ $stats['verified_users'] ?? 0 }} akun</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Order Aktif</p>
            <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ $stats['active_orders'] ?? 0 }}</p>
            <p class="mt-1 text-xs text-slate-500">Total semua order: {{ $stats['total_orders'] ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Saldo Escrow Tertahan</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-600">
                Rp {{ number_format($stats['escrow_amount'] ?? ($stats['escrow_total'] ?? 0), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-slate-500">Dana aman di sistem</p>
        </div>
        <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sengketa Terbuka</p>
            <p class="mt-2 text-3xl font-extrabold text-red-600">
                {{ $stats['pending_disputes'] ?? ($stats['open_disputes'] ?? 0) }}</p>
            <p class="mt-1 text-xs text-slate-500">Butuh keputusan admin</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Antrian Verifikasi Akun -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Antrian Verifikasi Akun</h2>
                <a href="{{ route('admin.verification.index') }}"
                    class="text-xs font-semibold text-purple-700 hover:underline">
                    Lihat Semua →
                </a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($pendingUsers ?? [] as $u)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-900">{{ $u->name }}</p>
                            <p class="text-xs text-slate-500">{{ $u->username ?? '-' }} · <span
                                    class="uppercase font-semibold">{{ $u->role }}</span></p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <form action="{{ route('admin.verification.approve', $u) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="px-3.5 py-1.5 text-xs font-bold rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition">
                                    ACC
                                </button>
                            </form>
                            <form action="{{ route('admin.verification.reject', $u) }}" method="POST"
                                onsubmit="return confirm('Tolak akun {{ $u->name }}?')">
                                @csrf
                                <button type="submit"
                                    class="px-3.5 py-1.5 text-xs font-bold rounded-xl bg-red-100 text-red-700 hover:bg-red-200 transition">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">
                        Tidak ada akun yang menunggu verifikasi saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        <!-- Order Terbaru -->
        <section class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-base font-bold text-slate-900">Order Terbaru</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentOrders ?? [] as $order)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-bold text-slate-900">Order #{{ substr($order->id, 0, 8) }}</p>
                            <p class="text-xs text-slate-500">
                                Escrow: Rp {{ number_format($order->escrow_amount ?? 0, 0, ',', '.') }}
                            </p>
                        </div>
                        <span class="px-2.5 py-1 text-xs font-bold rounded-full bg-slate-100 text-slate-700 uppercase">
                            {{ $order->status ?? ($order->order_status ?? 'PENDING') }}
                        </span>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-sm text-slate-400">
                        Belum ada transaksi order masuk.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
    </div>
@endsection
