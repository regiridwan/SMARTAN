<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SMARTAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="h-full flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 rounded-2xl shadow-xl border border-gray-100">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">SMARTAN Login</h2>
            <p class="mt-2 text-sm text-gray-600">Sistem Distribusi Hasil Panen</p>
        </div>

        @if(session('status'))
            <div class="bg-emerald-50 p-4 rounded-lg text-emerald-700 text-sm">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="bg-red-50 p-4 rounded-lg text-red-600 text-sm space-y-1">
                @foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach
            </div>
        @endif

        <form class="mt-8 space-y-6" action="{{ route('login.post') }}" method="POST">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700">Username</label>
                <input id="username" name="username" type="text" required value="{{ old('username') }}" 
                    class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Password</label>
                <input id="password" name="password" type="password" required 
                    class="mt-1 block w-full px-3 py-3 border border-gray-300 rounded-xl shadow-sm focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div class="flex items-center justify-between">
                <label class="flex items-center"><input type="checkbox" name="remember" class="h-4 w-4 text-emerald-600 rounded"> <span class="ml-2 text-sm text-gray-900">Ingat Saya</span></label>
            </div>
            <button type="submit" class="w-full py-3 px-4 rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 font-semibold shadow-md">Masuk</button>
        </form>

        <div class="mt-6 pt-6 border-t border-gray-100 text-xs">
            <p class="font-semibold text-gray-500 mb-2">Akun Demo Cepat:</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" onclick="fillDemo('admin1','admin 123$')" class="p-2 text-left bg-gray-50 hover:bg-emerald-50 border rounded-lg cursor-pointer">👑 <b>Admin</b><br>admin1</button>
                <button type="button" onclick="fillDemo('petani1','petani$1')" class="p-2 text-left bg-gray-50 hover:bg-emerald-50 border rounded-lg cursor-pointer">🌾 <b>Petani</b><br>petani1</button>
                <button type="button" onclick="fillDemo('distribusi1','distribusi$1')" class="p-2 text-left bg-gray-50 hover:bg-emerald-50 border rounded-lg cursor-pointer">🚚 <b>Pengantar</b><br>distribusi1</button>
                <button type="button" onclick="fillDemo('pengepul1','pengepul$1')" class="p-2 text-left bg-gray-50 hover:bg-emerald-50 border rounded-lg cursor-pointer">🏢 <b>Pengepul</b><br>pengepul1</button>
            </div>
        </div>
    </div>
    <script>function fillDemo(u,p){document.getElementById('username').value=u;document.getElementById('password').value=p;}</script>
</body>
</html>
