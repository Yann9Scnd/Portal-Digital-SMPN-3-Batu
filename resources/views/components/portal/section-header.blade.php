@props(['cat', 'subtitle'])
@php $c = config("estiba.categories.$cat"); @endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 pb-6 mb-6 border-b border-slate-200">
        <div class="flex items-start gap-3">
            <span class="w-11 h-11 rounded-xl bg-navy-900 text-gold-400 flex items-center justify-center shrink-0" aria-hidden="true"><i class="fas {{ $c['icon'] }}"></i></span>
            <div>
                <h1 class="text-2xl font-extrabold text-navy-900 tracking-tight">{{ $c['label'] === 'Jadwal' ? 'Jadwal Terbaru Sekolah' : $c['title'] }}</h1>
                <p class="text-sm text-slate-500 mt-0.5">{{ $subtitle }}</p>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-2.5">
            {{ $slot }}
        </div>
    </div>
</div>
