<div>
    <x-portal.section-header cat="jadwal" subtitle="Agenda akademik dan kegiatan SMPN 3 Batu. Seluruh waktu dalam WIB.">
        <div class="inline-flex rounded-xl border border-slate-300 bg-white p-1" role="group" aria-label="Mode tampilan">
            <button wire:click="$set('viewMode', 'calendar')" aria-pressed="{{ $viewMode === 'calendar' ? 'true' : 'false' }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $viewMode === 'calendar' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Kalender</button>
            <button wire:click="$set('viewMode', 'agenda')" aria-pressed="{{ $viewMode === 'agenda' ? 'true' : 'false' }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold {{ $viewMode === 'agenda' ? 'bg-navy-900 text-white' : 'text-slate-600 hover:bg-slate-50' }}">Agenda</button>
        </div>
        <x-portal.search-input placeholder="Cari kegiatan..." label="Cari kegiatan" />
        <select wire:model.live="categoryFilter" aria-label="Filter kategori" class="px-3 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-navy-700">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)<option value="{{ $cat }}">{{ $cat }}</option>@endforeach
        </select>
    </x-portal.section-header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" wire:loading.class="opacity-60" wire:target="search,categoryFilter,prevMonth,nextMonth">
        @if($categories->isNotEmpty())
            <ul class="flex flex-wrap gap-x-4 gap-y-1.5 mb-5 text-xs text-slate-600" aria-label="Keterangan kategori">
                @foreach($categories as $cat)
                    <li class="inline-flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full {{ $colors[$cat]['dot'] }}" aria-hidden="true"></span>{{ $cat }}</li>
                @endforeach
            </ul>
        @endif

        @if($viewMode === 'calendar')
            @php
                $offset = $current->copy()->startOfMonth()->dayOfWeekIso - 1;
                $today = now('Asia/Jakarta');
                $dayEvents = $selectedDay ? ($byDay[$selectedDay] ?? []) : [];
            @endphp
            <div class="grid lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="px-4 sm:px-5 py-3.5 bg-navy-900 text-white flex items-center justify-between">
                        <button wire:click="prevMonth" aria-label="Bulan sebelumnya" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400"><i class="fas fa-chevron-left text-xs" aria-hidden="true"></i></button>
                        <h2 class="font-bold text-gold-400" aria-live="polite">{{ $current->translatedFormat('F Y') }}</h2>
                        <button wire:click="nextMonth" aria-label="Bulan berikutnya" class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400"><i class="fas fa-chevron-right text-xs" aria-hidden="true"></i></button>
                    </div>
                    <div class="grid grid-cols-7 text-center text-[11px] font-bold text-navy-800 bg-slate-50 border-b border-slate-200 py-2">
                        @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $h)<div>{{ $h }}</div>@endforeach
                    </div>
                    <div class="grid grid-cols-7 gap-px bg-slate-100">
                        @for($i = 0; $i < $offset; $i++)<div class="bg-slate-50 min-h-14 sm:min-h-20"></div>@endfor
                        @for($day = 1; $day <= $current->daysInMonth; $day++)
                            @php
                                $list = $byDay[$day] ?? [];
                                $isToday = $today->year === $year && $today->month === $month && $today->day === $day;
                                $isSel = $selectedDay === $day;
                            @endphp
                            <button wire:click="selectDay({{ $day }})" aria-label="{{ $day }} {{ $current->translatedFormat('F') }}, {{ count($list) }} kegiatan" @if($isSel) aria-current="date" @endif
                                class="bg-white min-h-14 sm:min-h-20 p-1.5 flex flex-col items-center sm:items-start gap-1 text-left hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-navy-700 {{ $isSel ? 'ring-2 ring-inset ring-navy-700 bg-navy-50' : '' }}">
                                <span class="text-xs font-bold {{ $isToday ? 'inline-flex w-6 h-6 items-center justify-center rounded-full bg-gold-400 text-navy-950' : 'text-slate-700' }}">{{ $day }}</span>
                                <span class="flex flex-wrap gap-1 sm:hidden">
                                    @foreach(array_slice($list, 0, 3) as $ev)<span class="w-1.5 h-1.5 rounded-full {{ $colors[$ev->category]['dot'] }}"></span>@endforeach
                                </span>
                                <span class="hidden sm:flex flex-col gap-0.5 w-full">
                                    @foreach(array_slice($list, 0, 2) as $ev)
                                        <span class="flex items-center gap-1 text-[10px] font-semibold text-slate-700 truncate"><span class="w-1.5 h-1.5 rounded-full shrink-0 {{ $colors[$ev->category]['dot'] }}"></span><span class="truncate">{{ $ev->title }}</span></span>
                                    @endforeach
                                    @if(count($list) > 2)<span class="text-[10px] font-semibold text-navy-700">+{{ count($list) - 2 }} lagi</span>@endif
                                </span>
                            </button>
                        @endfor
                    </div>
                </div>

                <aside class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 h-fit" aria-label="Agenda hari terpilih">
                    <h2 class="font-bold text-navy-900">{{ $selectedDay ? $current->copy()->day($selectedDay)->translatedFormat('l, d F Y') : 'Pilih tanggal' }}</h2>
                    <div class="mt-4 space-y-3">
                        @forelse($dayEvents as $ev)
                            <button wire:click="selectEvent({{ $ev->id }})" class="w-full text-left rounded-xl border border-slate-200 p-3.5 hover:border-navy-600 hover:bg-navy-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2 py-0.5 rounded-full {{ $colors[$ev->category]['pill'] }}">{{ $ev->category }}</span>
                                <span class="block font-bold text-sm text-navy-900 mt-1.5 leading-snug">{{ $ev->title }}</span>
                                <span class="block text-xs text-slate-500 mt-1">@if($ev->start_time){{ substr($ev->start_time, 0, 5) }} WIB @endif @if($ev->location)&middot; {{ $ev->location }}@endif</span>
                            </button>
                        @empty
                            <p class="text-sm text-slate-500">{{ $selectedDay ? 'Tidak ada kegiatan pada tanggal ini.' : 'Pilih tanggal pada kalender untuk melihat agenda.' }}</p>
                        @endforelse
                    </div>
                </aside>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($events as $ev)
                    <button wire:click="selectEvent({{ $ev->id }})" class="text-left bg-white rounded-2xl border border-slate-200 p-5 shadow-sm card-hover flex flex-col focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700">
                        <span class="self-start text-[11px] font-bold px-2.5 py-1 rounded-full {{ $colors[$ev->category]['pill'] }}">{{ $ev->category }}</span>
                        <span class="block font-bold text-navy-900 mt-3 leading-snug">{{ $ev->title }}</span>
                        <span class="block text-sm text-slate-600 mt-1.5 line-clamp-2 min-h-[2.6rem]">{{ $ev->description }}</span>
                        <span class="mt-auto pt-4 text-xs font-semibold text-slate-700 border-t border-slate-100 mt-4"><i class="fas fa-clock text-gold-600 mr-1.5" aria-hidden="true"></i>{{ $ev->start_date->translatedFormat('d M Y') }}@if($ev->start_time), {{ substr($ev->start_time, 0, 5) }} WIB @endif</span>
                    </button>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">Belum ada jadwal yang dipublikasikan.</div>
                @endforelse
            </div>
        @endif
    </div>

    @if($selectedEvent)
        @php $pill = $colors[$selectedEvent->category]['pill'] ?? 'bg-slate-100 text-slate-700'; @endphp
        <div class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm flex items-center justify-center z-50 p-3 sm:p-5" role="dialog" aria-modal="true" aria-labelledby="judul-event" wire:keydown.escape="$set('selectedEventId', null)">
            <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden">
                <div class="bg-navy-900 px-5 py-4 flex items-start justify-between gap-3 text-white">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gold-400">{{ $selectedEvent->category }}</p>
                        <h2 id="judul-event" class="font-bold leading-snug">{{ $selectedEvent->title }}</h2>
                    </div>
                    <button wire:click="$set('selectedEventId', null)" aria-label="Tutup" class="text-slate-300 hover:text-white p-2 -m-1 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400"><i class="fas fa-times text-lg" aria-hidden="true"></i></button>
                </div>
                <dl class="p-5 space-y-2.5 text-sm text-slate-700">
                    <div class="flex gap-3"><dt class="w-20 shrink-0 font-semibold text-slate-500">Tanggal</dt><dd>{{ $selectedEvent->start_date->translatedFormat('d F Y') }}@if($selectedEvent->end_date) &ndash; {{ $selectedEvent->end_date->translatedFormat('d F Y') }}@endif</dd></div>
                    @if($selectedEvent->start_time)<div class="flex gap-3"><dt class="w-20 shrink-0 font-semibold text-slate-500">Waktu</dt><dd>{{ substr($selectedEvent->start_time, 0, 5) }}{{ $selectedEvent->end_time ? ' – '.substr($selectedEvent->end_time, 0, 5) : '' }} WIB</dd></div>@endif
                    @if($selectedEvent->location)<div class="flex gap-3"><dt class="w-20 shrink-0 font-semibold text-slate-500">Lokasi</dt><dd>{{ $selectedEvent->location }}</dd></div>@endif
                    @if($selectedEvent->description)<div class="pt-2 border-t border-slate-100 leading-relaxed">{{ $selectedEvent->description }}</div>@endif
                </dl>
                <div class="bg-slate-50 px-5 py-3.5 border-t border-slate-200 flex items-center justify-end gap-2">
                    @if($selectedEvent->attachment)
                        <a href="{{ route('media.show', ['mediaFile' => $selectedEvent->attachment_id, 'download' => 1]) }}" class="bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold px-4 py-2 rounded-xl"><i class="fas fa-paperclip text-gold-400 mr-1" aria-hidden="true"></i>Unduh Lampiran</a>
                    @endif
                    <button wire:click="$set('selectedEventId', null)" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-semibold px-4 py-2 rounded-xl">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
