<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Verifikasi Akun - SMARTAN Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <header class="bg-slate-900 text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <span class="bg-emerald-500 text-white p-2 rounded-lg font-bold">🌾 SMARTAN</span>
                    <span class="text-sm text-slate-300 font-medium">Master Admin Portal</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-xs bg-slate-800 px-3 py-1.5 rounded-lg text-slate-300">
                        👤 {{ auth()->user()->name }} (Admin)
                    </span>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        <!-- Main Content Container -->
        <main class="max-w-7xl mx-auto px-4 py-8 flex-1 w-full">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Manajemen Verifikasi Akun (KYC)</h1>
                    <p class="text-slate-600 text-sm">Setujui atau tolak pendaftaran Petani, Pengantar, dan Pengepul sebelum dapat bertransaksi.</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('admin.dashboard') }}" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs px-4 py-2 rounded-xl font-medium transition shadow-sm">
                        ← Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <!-- Flash Message -->
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-6 text-sm shadow-sm flex items-center justify-between">
                    <span>✅ {{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-emerald-600 font-bold">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl mb-6 text-sm shadow-sm flex items-center justify-between">
                    <span>❌ {{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="text-rose-600 font-bold">&times;</button>
                </div>
            @endif

            <!-- Tabs Filter -->
            <div class="flex space-x-2 mb-6 border-b border-slate-200 pb-3">
                <a href="{{ route('admin.verifications.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === 'pending' ? 'bg-amber-500 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    ⏳ Pending Approval
                </a>
                <a href="{{ route('admin.verifications.index', ['status' => 'verified']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === 'verified' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    ✅ Verified / Disetujui
                </a>
                <a href="{{ route('admin.verifications.index', ['status' => 'all']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $status === 'all' ? 'bg-slate-800 text-white shadow-md' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                    📋 Semua Akun
                </a>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100 text-slate-700 text-xs uppercase font-semibold tracking-wider">
                                <th class="p-4">Nama Pengguna</th>
                                <th class="p-4">Username</th>
                                <th class="p-4">Role / Peran</th>
                                <th class="p-4">Status Verifikasi</th>
                                <th class="p-4">Status Aktif</th>
                                <th class="p-4">Tanggal Daftar</th>
                                <th class="p-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse($users as $u)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-4 font-medium text-slate-800">{{ $u->name }}</td>
                                    <td class="p-4 text-slate-600 text-xs font-mono">{{ $u->username }}</td>
                                    <td class="p-4">
                                        <span class="inline-block px-2.5 py-1 rounded-lg text-xs font-bold uppercase 
                                            {{ $u->role === 'petani' ? 'bg-emerald-100 text-emerald-800' : ($u->role === 'pengantar' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800') }}">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        @if($u->is_verified)
                                            <span class="inline-flex items-center text-xs text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full font-semibold">
                                                ✅ Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center text-xs text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full font-semibold">
                                                ⏳ Menunggu ACC
                                            </span>
                                        @endif
                                    </td>
                                    <td class="p-4">
                                        @if($u->is_active)
                                            <span class="text-xs text-emerald-600 font-medium">Aktif</span>
                                        @else
                                            <span class="text-xs text-rose-600 font-medium">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="p-4 text-xs text-slate-500">{{ $u->created_at->format('d M Y H:i') }}</td>
                                    <td class="p-4 text-right space-x-2">
                                        @if(!$u->is_verified)
                                            <form action="{{ route('admin.verifications.approve', $u->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition shadow-sm">
                                                    ✔ ACC
                                                </button>
                                            </form>
                                        @endif
                                        @if($u->is_verified || $u->is_active)
                                            <form action="{{ route('admin.verifications.reject', $u->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menolak/menonaktifkan akun ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white text-xs px-3 py-1.5 rounded-lg font-medium transition shadow-sm">
                                                    ✖ Tolak / Blokir
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-8 text-center text-slate-500 text-sm">
                                        Tidak ada data pengguna dalam kategori ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($users->hasPages())
                    <div class="p-4 border-t border-slate-200">
                        {{ $users->appends(['status' => $status])->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>