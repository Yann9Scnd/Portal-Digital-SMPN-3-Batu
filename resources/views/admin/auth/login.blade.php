<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Backend — ESTIBA SMPN 3 Batu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smpn3batu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-950 flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
        <div class="bg-navy-900 px-6 py-6 text-center border-b-4 border-gold-500">
            <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="Logo SMPN 3 Batu" class="h-16 mx-auto object-contain drop-shadow">
            <h1 class="mt-3 text-lg font-bold text-white">Login Akses Guru</h1>
            <p class="text-xs text-slate-300">ESTIBA JUARA - Verifikasi Pengelola Portal SMPN 3 Batu</p>
        </div>

        <div class="p-6">
            @if(session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-3 py-2.5 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-3 py-2.5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="login" class="block text-sm font-medium text-slate-700 mb-1">Email atau Username</label>
                    <input id="login" name="login" type="text" value="{{ old('login') }}" required autofocus
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" name="password" type="password" required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-700 focus:ring-2 focus:ring-navy-700/20 outline-none">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-navy-900">
                    <span>Ingat saya</span>
                </label>

                <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm transition">
                    Masuk ke Backend
                </button>
            </form>
        </div>
    </div>
</body>
</html>
