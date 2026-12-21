<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMARTAN - Sistem Distribusi Hasil Panen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white font-bold text-xl">S</div>
                <span class="text-2xl font-black text-slate-900">SMART<span class="text-green-600">AN</span></span>
            </div>
            <div class="flex items-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-xl">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 bg-white border border-slate-300 text-slate-700 font-semibold rounded-xl hover:bg-slate-100">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="px-5 py-2.5 bg-green-600 text-white font-semibold rounded-xl hover:bg-green-700">Daftar</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </header>
    <section class="py-16 px-4 text-center max-w-4xl mx-auto">
        <h1 class="text-4xl sm:text-5xl font-black text-slate-900 mb-6">Distribusi Hasil Panen <span class="text-green-600">Transparan & Cepat</span></h1>
        <p class="text-lg text-slate-600 mb-8">Platform rantai pasok digital untuk Petani, Pengantar, dan Pengepul/Supermarket.</p>
        <div class="flex justify-center gap-4">
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-8 py-4 bg-green-600 text-white font-bold rounded-2xl shadow-lg hover:bg-green-700">Mulai Sekarang (Daftar)</a>
            @endif
            <a href="{{ route('login') }}" class="px-8 py-4 bg-white border-2 border-slate-200 text-slate-700 font-bold rounded-2xl hover:bg-slate-50">Masuk Akun</a>
        </div>
    </section>
</body>
</html>
