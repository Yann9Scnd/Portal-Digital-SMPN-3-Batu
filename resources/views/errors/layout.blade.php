<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — SMPN 3 Batu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smpn3batu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-navy-950 text-white font-sans flex items-center justify-center p-6">
    <main class="max-w-md text-center">
        <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="Logo SMPN 3 Batu" class="h-20 w-auto mx-auto">
        <p class="mt-6 text-6xl font-extrabold text-gold-400 tracking-tight">@yield('code')</p>
        <h1 class="mt-2 text-xl font-bold">@yield('title')</h1>
        <p class="mt-2 text-sm text-slate-300 leading-relaxed">@yield('message')</p>
        <a href="{{ url('/') }}" class="mt-7 inline-block bg-gold-400 hover:bg-gold-500 text-navy-950 text-sm font-bold px-6 py-2.5 rounded-xl">Kembali ke Beranda</a>
    </main>
</body>
</html>
