@php
    $roleTitles = [
        'admin' => ['title' => 'Dashboard Master Admin', 'desc' => 'Monitoring seluruh sistem, verifikasi aktor, dan manajemen transaksi.', 'bg' => 'bg-purple-600', 'badge' => 'Admin'],
        'petani' => ['title' => 'Dashboard Petani', 'desc' => 'Manajemen stok hasil panen, pencatatan komoditas, dan pemantauan order masuk.', 'bg' => 'bg-emerald-600', 'badge' => 'Petani'],
        'pengantar' => ['title' => 'Dashboard Kurir / Pengantar', 'desc' => 'Manajemen tugas pengantaran, pembaruan status logistik, dan bukti serah terima.', 'bg' => 'bg-blue-600', 'badge' => 'Pengantar'],
        'pengepul' => ['title' => 'Dashboard Pengepul / Pembeli', 'desc' => 'Pemesanan hasil panen, pencarian komoditas segar, dan pembayaran escrow.', 'bg' => 'bg-amber-600', 'badge' => 'Pengepul'],
    ];
    $currentRole = $role ?? auth()->user()->role ?? 'pengepul';
    $meta = $roleTitles[$currentRole] ?? $roleTitles['pengepul'];
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meta['title'] }} - SMARTAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-full">
    <div class="min-h-full flex flex-col">
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center space-x-3">
                        <span class="text-xl font-black text-emerald-600">🌾 SMARTAN</span>
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 uppercase tracking-wider">{{ $meta['badge'] }}</span>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="text-right hidden sm:block">
                            <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name ?? 'Pengguna' }}</p>
                            <p class="text-xs text-gray-500">{{ auth()->user()->email ?? '' }}</p>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-xl text-white bg-red-600 hover:bg-red-700 shadow-sm transition">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        <main class="flex-1 max-w-7xl w-full mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-200 p-6 sm:p-10">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="p-3 rounded-2xl text-white {{ $meta['bg'] }} shadow-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $meta['title'] }}</h1>
                        <p class="text-sm text-gray-600 mt-1">{{ $meta['desc'] }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Status</p>
                        <p class="text-lg font-bold text-emerald-600 mt-1">Aktif & Terverifikasi</p>
                    </div>
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Username</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">{{ auth()->user()->username ?? '-' }}</p>
                    </div>
                    <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                        <p class="text-xs text-gray-500 font-semibold uppercase">Telepon</p>
                        <p class="text-lg font-bold text-gray-800 mt-1">{{ auth()->user()->phone ?? 'Belum diset' }}</p>
                    </div>
                </div>
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Informasi Sistem</h3>
                    <p class="text-sm text-gray-600">Anda berhasil login ke sistem distribusi hasil panen SMARTAN.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
