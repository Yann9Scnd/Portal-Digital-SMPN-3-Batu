<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aktivasi Akun — ESTIBA SMPN 3 Batu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smpn3batu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-navy-950 flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-200">
        <div class="bg-navy-900 px-6 py-6 text-center border-b-4 border-gold-500">
            <h1 class="text-lg font-bold text-white">Aktivasi Akun Guru</h1>
            <p class="text-xs text-slate-300">ESTIBA — SMPN 3 Batu</p>
        </div>

        <div class="p-6">
            @if($invalid)
                <div class="rounded-lg bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm mb-4">
                    Tautan undangan tidak valid atau sudah kedaluwarsa. Hubungi Admin untuk mengirim ulang undangan.
                </div>
                <a href="{{ route('admin.login') }}" class="block text-center w-full py-2.5 rounded-lg bg-navy-900 text-white text-sm font-medium">
                    Kembali ke Login
                </a>
            @else
                <p class="text-sm text-slate-600 mb-4">
                    Halo <strong>{{ $user->name }}</strong> ({{ $user->email }}). Silakan buat password untuk mengaktifkan akun Anda.
                </p>

                @if($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-3 py-2.5 text-sm">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.invite.accept', $token) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru (min. 8 karakter)</label>
                        <input id="password" name="password" type="password" required minlength="8"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-700 outline-none">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-navy-700 outline-none">
                    </div>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-lg bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm">
                        Aktifkan Akun
                    </button>
                </form>
            @endif
        </div>
    </div>
</body>
</html>
