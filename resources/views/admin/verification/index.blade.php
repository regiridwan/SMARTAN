@extends('dashboard')
@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border">
        <h1 class="text-xl font-bold text-gray-900 mb-1">Manajemen Verifikasi Akun (KYC)</h1>
        <p class="text-xs text-gray-500 mb-6">Setujui atau tolak pendaftaran petani, pengantar, dan pengepul sebelum dapat mengakses fitur transaksi.</p>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 uppercase text-xs text-gray-700">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Status Verifikasi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($pendingUsers as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 font-semibold text-gray-900">{{ $user->name }}</td>
                            <td class="p-3"><span class="bg-blue-100 text-blue-800 text-xs px-2.5 py-1 rounded font-bold uppercase">{{ $user->role }}</span></td>
                            <td class="p-3 text-gray-600">{{ $user->email }}</td>
                            <td class="p-3">
                                @if($user->is_verified)
                                    <span class="bg-emerald-100 text-emerald-800 text-xs px-2.5 py-1 rounded font-bold">VERIFIED</span>
                                @else
                                    <span class="bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded font-bold">PENDING</span>
                                @endif
                            </td>
                            <td class="p-3 text-center space-x-2">
                                @if(!$user->is_verified)
                                    <form action="{{ route('admin.verification.approve', $user) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">ACC</button>
                                    </form>
                                    <form action="{{ route('admin.verification.reject', $user) }}" method="POST" class="inline" onsubmit="return confirm('Tolak user ini?')">
                                        @csrf
                                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg text-xs font-bold transition">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400 font-medium">Sudah disetujui</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-400">Tidak ada data pendaftaran yang perlu diverifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
