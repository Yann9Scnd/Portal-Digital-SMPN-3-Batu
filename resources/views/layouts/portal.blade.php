<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Portal Resmi SMPN 3 Batu — ESTIBA' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smpn3batu.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col selection:bg-navy-900 selection:text-gold-400">
    @php
        $navItems = [
            ['route' => 'portal.home', 'icon' => 'fa-home', 'label' => 'Beranda'],
            ['route' => 'portal.jadwal', 'icon' => 'fa-calendar-alt', 'label' => 'Jadwal'],
            ['route' => 'portal.ebook', 'icon' => 'fa-book-open', 'label' => 'E-Book'],
            ['route' => 'portal.sarpras', 'icon' => 'fa-building', 'label' => 'Sarpras'],
            ['route' => 'portal.labipa', 'icon' => 'fa-flask', 'label' => 'Lab IPA'],
        ];
    @endphp

    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-gold-400 focus:text-navy-950 focus:font-bold focus:px-4 focus:py-2 focus:rounded-lg">Lewati ke konten</a>

    <header class="bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[72px] flex items-center gap-3 sm:gap-4">
            <img src="{{ asset('images/logo-um.png') }}" alt="Universitas Negeri Malang" class="h-8 sm:h-10 w-auto shrink-0">
            <img src="{{ asset('images/logo-um-mengajar.png') }}" alt="UM Mengajar" class="h-8 sm:h-10 w-auto shrink-0">
            <span class="h-8 w-px bg-slate-200 shrink-0" aria-hidden="true"></span>
            <a href="{{ route('portal.home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="Logo SMPN 3 Batu" class="h-10 sm:h-12 w-auto shrink-0">
                <span class="min-w-0">
                    <span class="block text-base sm:text-xl font-extrabold text-navy-900 tracking-tight leading-none">SMPN 3 BATU</span>
                    <span class="block text-[11px] sm:text-xs font-medium text-slate-500 mt-1 truncate">Portal Digital Informasi &amp; Sarana</span>
                </span>
            </a>
            <span class="hidden lg:inline-flex ml-auto items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100 border border-slate-200 rounded-full px-3 py-1.5">
                <i class="fas fa-eye text-navy-700" aria-hidden="true"></i> Mode Siswa &middot; hanya lihat
            </span>
        </div>
        <div class="bg-gold-400 text-navy-950">
            <p class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1.5 text-[11px] sm:text-xs font-bold tracking-wide text-center sm:text-left">
                ESTIBA JUARA <span class="hidden sm:inline font-semibold">&mdash; Bersih, Peduli, Berkarakter, &amp; Berprestasi!</span>
            </p>
        </div>
    </header>

    <nav class="bg-navy-900 text-white shadow-md sticky top-0 z-30" aria-label="Navigasi portal">
        <div class="max-w-7xl mx-auto px-2 sm:px-6 lg:px-8 relative">
            <ul class="flex overflow-x-auto no-scrollbar">
                @foreach($navItems as $nav)
                    @php $active = request()->routeIs($nav['route']); @endphp
                    <li class="shrink-0">
                        <a href="{{ route($nav['route']) }}" @if($active) aria-current="page" @endif
                            class="flex items-center gap-2 px-4 py-3.5 text-sm whitespace-nowrap border-b-[3px] outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-gold-400 transition {{ $active ? 'border-gold-400 text-gold-400 font-bold' : 'border-transparent text-slate-300 hover:text-white font-medium' }}">
                            <i class="fas {{ $nav['icon'] }} text-xs" aria-hidden="true"></i>{{ $nav['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <span class="pointer-events-none absolute right-0 top-0 h-full w-8 bg-gradient-to-l from-navy-900 to-transparent sm:hidden" aria-hidden="true"></span>
        </div>
    </nav>

    <main id="konten" class="flex-grow w-full">
        {{ $slot }}
    </main>

    <footer class="bg-navy-950 text-slate-400 text-sm mt-16 border-t-4 border-gold-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid gap-8 md:grid-cols-3">
            <div class="flex items-start gap-3">
                <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="" class="h-12 w-auto shrink-0">
                <div>
                    <p class="font-bold text-white">SMP Negeri 3 Batu</p>
                    <p class="mt-1 text-xs leading-relaxed">{{ \App\Models\SchoolSetting::getValue('school_address', 'Jl. Ir. Soekarno No. 88, Beji, Kec. Junrejo, Kota Batu, Jawa Timur 65326') }}</p>
                </div>
            </div>
            <nav aria-label="Tautan cepat">
                <p class="font-bold text-white mb-3">Tautan Cepat</p>
                <ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs">
                    @foreach(array_slice($navItems, 1) as $nav)
                        <li><a href="{{ route($nav['route']) }}" class="hover:text-gold-400 focus-visible:text-gold-400 outline-none">{{ $nav['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div>
                <p class="font-bold text-white mb-3">Kemitraan</p>
                <p class="text-xs leading-relaxed">Universitas Negeri Malang &amp; program UM Mengajar.</p>
            </div>
        </div>
        <div class="border-t border-navy-800 py-4 text-center text-xs text-slate-500">&copy; {{ date('Y') }} SMPN 3 Batu. Hak Cipta Dilindungi.</div>
    </footer>

    @livewireScripts
</body>
</html>
