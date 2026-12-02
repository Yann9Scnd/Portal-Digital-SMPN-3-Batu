<div>
    <section class="hero-gradient text-white relative overflow-hidden isolate"
        x-data="{ i: 0, n: {{ count($slides) }}, paused: false, timer: null,
            go(k) { this.i = (k + this.n) % this.n },
            start() { if (this.n > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.timer = setInterval(() => { if (!this.paused) this.go(this.i + 1) }, 5000) } }"
        x-init="start()" @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false"
        aria-roledescription="carousel" aria-label="Foto kegiatan SMPN 3 Batu">
        @foreach($slides as $k => $src)
            <img src="{{ asset($src) }}" alt="" @if($k > 0) loading="lazy" @endif
                class="absolute inset-0 -z-20 w-full h-full object-cover object-[50%_35%] transition-opacity duration-1000"
                :class="i === {{ $k }} ? 'opacity-100' : 'opacity-0'" :aria-hidden="i !== {{ $k }}">
        @endforeach
        @if(count($slides))
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-navy-950/95 via-navy-900/80 to-navy-800/40"></div>
            <div class="absolute inset-0 -z-10 bg-gradient-to-t from-navy-950/70 via-transparent to-transparent"></div>
        @else
            <img src="{{ asset('images/logo-smpn3batu.png') }}" alt="" aria-hidden="true" class="hidden md:block absolute right-8 top-1/2 -translate-y-1/2 w-72 lg:w-80 opacity-[0.09] pointer-events-none select-none">
        @endif

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24 relative flex items-center min-h-[440px] sm:min-h-[480px] lg:min-h-[540px]">
            <div class="max-w-2xl">
                <p class="text-gold-400 text-xs font-bold uppercase tracking-[0.18em] mb-3">Sistem Informasi &amp; Inventaris Sekolah</p>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">Portal Digital Informasi &amp; Sarana SMPN 3 Batu</h1>
                <p class="mt-4 text-slate-100 text-sm sm:text-base leading-relaxed">Jadwal kegiatan, koleksi e-book perpustakaan, serta data sarana prasarana dan Laboratorium IPA, terbuka untuk semua siswa tanpa perlu login.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('portal.jadwal') }}" class="inline-flex items-center gap-2 bg-gold-400 hover:bg-gold-500 text-navy-950 text-sm font-bold px-5 py-2.5 rounded-xl transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <i class="fas fa-calendar-alt" aria-hidden="true"></i> Lihat Jadwal
                    </a>
                    <a href="{{ route('portal.ebook') }}" class="inline-flex items-center gap-2 border border-white/40 hover:bg-white/10 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <i class="fas fa-book-open" aria-hidden="true"></i> Jelajahi E-Book
                    </a>
                </div>
            </div>
        </div>

        @if(count($slides) > 1)
            <div class="absolute bottom-4 right-4 sm:right-8 flex items-center gap-2" role="group" aria-label="Pilih foto">
                @foreach($slides as $k => $src)
                    <button type="button" @click="go({{ $k }})" aria-label="Foto {{ $k + 1 }}" :aria-current="i === {{ $k }}"
                        class="h-2 rounded-full transition-all duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400 focus-visible:ring-offset-2 focus-visible:ring-offset-navy-900"
                        :class="i === {{ $k }} ? 'w-8 bg-gold-400' : 'w-2 bg-white/50 hover:bg-white/80'"></button>
                @endforeach
            </div>
        @endif
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <section class="-mt-8 relative grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4" aria-label="Ringkasan data">
            @foreach(config('estiba.categories') as $key => $c)
                <a href="{{ route($c['route']) }}" class="bg-white rounded-2xl border border-slate-200 shadow-md p-4 sm:p-5 card-hover group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                    <span class="w-10 h-10 rounded-xl bg-navy-900 text-gold-400 flex items-center justify-center mb-3" aria-hidden="true"><i class="fas {{ $c['icon'] }}"></i></span>
                    <span class="block text-3xl font-extrabold text-navy-900 leading-none">{{ $stats[$key] }}</span>
                    <span class="block text-sm font-semibold text-slate-600 mt-1.5">{{ $c['title'] }}</span>
                </a>
            @endforeach
        </section>

        <section class="mt-12" aria-labelledby="judul-terbaru">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-5">
                <div>
                    <h2 id="judul-terbaru" class="text-xl font-extrabold text-navy-900 tracking-tight">Pembaruan Terbaru</h2>
                    <p class="text-sm text-slate-500 mt-0.5">Informasi yang baru dipublikasikan dari tiap kategori.</p>
                </div>
                <x-portal.search-input placeholder="Cari jadwal, buku, fasilitas..." label="Cari pembaruan" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4" wire:loading.class="opacity-60" wire:target="search">
                @forelse($latest as $row)
                    @php $c = config('estiba.categories.'.$row['cat']); @endphp
                    <a href="{{ route($c['route']) }}" class="bg-white rounded-2xl border border-slate-200 shadow-sm card-hover flex flex-col overflow-hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                        @if($row['image'])
                            <img src="{{ route('media.show', $row['image']) }}" alt="" loading="lazy" width="900" height="560" class="w-full aspect-[16/10] object-cover bg-slate-100">
                        @else
                            <div class="w-full aspect-[16/10] bg-gradient-to-br from-navy-50 to-navy-100 flex items-center justify-center text-navy-700" aria-hidden="true"><i class="fas {{ $c['icon'] }} text-3xl"></i></div>
                        @endif
                        <div class="p-4 flex flex-col flex-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-gold-600">{{ $c['label'] }}</span>
                            <h3 class="font-bold text-navy-900 text-sm leading-snug line-clamp-2 mt-1">{{ $row['title'] }}</h3>
                            <p class="text-xs text-slate-500 line-clamp-2 mt-1.5 min-h-[2rem]">{{ $row['detail'] }}</p>
                            <p class="mt-auto pt-3 text-xs font-semibold text-slate-700 border-t border-slate-100 mt-3"><i class="fas {{ $c['metaIcon'] }} text-gold-600 mr-1.5" aria-hidden="true"></i>{{ $row['meta'] }}</p>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">Belum ada informasi yang cocok.</div>
                @endforelse
            </div>
        </section>
    </div>
</div>
