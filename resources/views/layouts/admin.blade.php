<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Backend ESTIBA — SMPN 3 Batu' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-smpn3batu.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 font-sans antialiased" x-data="{ sidebarOpen: false }">
    <div class="min-h-screen flex">
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden" x-transition.opacity></div>

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-navy-900 text-slate-100 flex flex-col transition-transform duration-200 lg:translate-x-0 shrink-0">
            <div class="h-16 px-4 flex items-center justify-between border-b border-navy-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="Logo SMPN 3 Batu" class="w-9 h-9 object-contain">
                    <div>
                        <div class="font-bold text-sm leading-tight">ESTIBA Admin</div>
                        <div class="text-[11px] text-slate-400">SMPN 3 Batu</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded hover:bg-navy-800 text-slate-300">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Dashboard</span>
                </a>

                @if(auth()->user()->canModule('jadwal', 'view'))
                <a href="{{ route('admin.jadwal') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.jadwal*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Jadwal Sekolah</span>
                </a>
                @endif

                @if(auth()->user()->canModule('ebook', 'view'))
                <a href="{{ route('admin.ebook') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.ebook*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>E-Book Perpustakaan</span>
                </a>
                @endif

                @if(auth()->user()->canModule('sarpras', 'view'))
                <a href="{{ route('admin.sarpras') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.sarpras*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Sarana Prasarana</span>
                </a>
                @endif

                @if(auth()->user()->canModule('labipa', 'view'))
                <a href="{{ route('admin.labipa') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.labipa*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Laboratorium IPA</span>
                </a>
                @endif

                @if(auth()->user()->canModule('laporan', 'view'))
                <a href="{{ route('admin.laporan') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.laporan*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Laporan & Ekspor</span>
                </a>
                @endif

                @if(auth()->user()->canModule('pengguna', 'view'))
                <a href="{{ route('admin.users') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Pengguna & Akses</span>
                </a>
                @endif

                <a href="{{ route('admin.audit') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.audit*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Audit Log</span>
                </a>

                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.backups') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.backups*') ? 'bg-navy-800 text-gold-400 font-medium' : 'hover:bg-navy-800 text-slate-200' }}">
                    <span>Backup & Restore</span>
                </a>
                @endif
            </nav>

            <div class="p-3 border-t border-navy-800 text-xs text-slate-400">
                <div class="font-medium text-slate-200 truncate">{{ auth()->user()->name }}</div>
                <div class="truncate">{{ auth()->user()->isAdmin() ? 'Administrator' : 'Guru' }}</div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Buka sidebar">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="font-semibold text-navy-900 text-base sm:text-lg truncate">{{ $header ?? 'Dashboard' }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('portal.home') }}" target="_blank" class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 hover:bg-slate-50">
                        Lihat Portal
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-navy-900 text-white text-xs font-medium hover:bg-navy-800">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>

    @livewireScripts
</body>
</html>
