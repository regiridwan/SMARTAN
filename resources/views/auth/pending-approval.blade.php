<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan - SMARTAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-amber-50 text-gray-800 font-sans antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 text-center border border-amber-200">
            <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl shadow-inner">
                ⏳
            </div>
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Menunggu Verifikasi Admin</h1>
            <p class="text-sm text-gray-600 mb-6">
                Halo, <span class="font-semibold text-gray-800">{{ $user->name }}</span> (Role: <span class="uppercase font-bold text-amber-600">{{ $user->role }}</span>). Akun Anda saat ini berstatus <span class="bg-amber-100 text-amber-800 px-2 py-0.5 rounded text-xs font-bold">PENDING_APPROVAL</span>. Master Admin sedang memeriksa data Anda sebelum diberikan akses penuh ke sistem distribusi panen.
            </p>
            <div class="bg-gray-50 rounded-xl p-4 text-xs text-gray-500 mb-6 text-left border">
                <p class="font-semibold text-gray-700 mb-1">Catatan Akun Demo:</p>
                <p>Jika Anda menggunakan akun demo (`petani1`, `distribusi1`, `pengepul1`), pastikan Anda masuk menggunakan kredensial seeder awal atau minta Admin untuk menekan tombol **ACC (Approve)** di panel manajemen admin.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg transition active:scale-95">
                    Keluar / Ganti Akun
                </button>
            </form>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Persetujuan Admin - SMARTAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8 border border-slate-100 text-center">
            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl font-bold shadow-inner">
                ⏳
            </div>
            
            <h1 class="text-2xl font-bold text-slate-800 mb-2">Menunggu Persetujuan Master Admin</h1>
            <p class="text-slate-600 text-sm mb-6">
                Halo <span class="font-semibold text-slate-800">{{ $user->name }}</span> ({{ ucfirst($user->role) }}), akun Anda saat ini sedang dalam status <span class="inline-block bg-amber-100 text-amber-800 text-xs px-2.5 py-1 rounded-full font-semibold">PENDING_APPROVAL</span>.
            </p>

            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-left text-xs text-amber-900 mb-6 space-y-2">
                <p class="font-semibold">ℹ️ Informasi Sistem:</p>
                <p>Sesuai aturan keamanan SMARTAN, seluruh aktor wajib diverifikasi terlebih dahulu oleh Master Admin sebelum dapat mengakses fitur input stok, transaksi, maupun penarikan dana.</p>
            </div>

            <div class="space-y-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full bg-slate-800 hover:bg-slate-900 text-white font-medium py-2.5 px-4 rounded-xl transition duration-200 text-sm shadow-md">
                        Keluar / Masuk Akun Lain
                    </button>
                </form>
                <a href="{{ route('login') }}" class="block text-xs text-slate-500 hover:text-slate-700 underline">
                    Muat ulang status verifikasi
                </a>
            </div>
        </div>
    </div>
</body>
</html>
