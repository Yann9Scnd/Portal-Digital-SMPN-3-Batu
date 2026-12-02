@props(['item', 'icon', 'fallbackLabel', 'okLabel' => 'Baik'])
@php $cond = config('estiba.condition.'.$item->condition); @endphp
<article class="bg-white rounded-2xl border border-slate-200 shadow-sm card-hover flex flex-col overflow-hidden">
    @if($item->photo_file_id)
        <img src="{{ route('media.show', $item->photo_file_id) }}" alt="{{ $item->name }}" loading="lazy" width="900" height="560" class="w-full aspect-[16/10] object-cover bg-slate-100">
    @else
        <div class="w-full aspect-[16/10] bg-gradient-to-br from-navy-50 to-navy-100 flex flex-col items-center justify-center gap-2 text-navy-700" role="img" aria-label="Foto {{ $item->name }} belum tersedia">
            <i class="fas {{ $icon }} text-4xl" aria-hidden="true"></i>
            <span class="text-[11px] font-semibold uppercase tracking-wider text-navy-600/70">{{ $fallbackLabel }}</span>
        </div>
    @endif
    <div class="p-5 flex flex-col flex-1">
        <div class="flex items-center justify-between gap-2 mb-3">
            <span class="text-[11px] font-semibold text-navy-700 bg-navy-50 px-2.5 py-1 rounded-full truncate">{{ $item->category }}</span>
            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold px-2.5 py-1 rounded-full shrink-0 {{ $cond['class'] }}">
                <i class="fas {{ $cond['icon'] }} text-[10px]" aria-hidden="true"></i>{{ $item->condition === 'baik' ? $okLabel : $cond['label'] }}
            </span>
        </div>
        <h2 class="font-bold text-navy-900 text-base leading-snug">{{ $item->name }}</h2>
        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mt-1.5 min-h-[3.9rem]">{{ $item->description }}</p>
        <dl class="mt-auto pt-4 flex items-center justify-between gap-3 text-xs border-t border-slate-100 mt-4">
            <div class="flex items-center gap-1.5 min-w-0 text-slate-600"><dt class="sr-only">Lokasi</dt><dd class="truncate"><i class="fas fa-map-marker-alt text-gold-600 mr-1.5" aria-hidden="true"></i>{{ $item->public_location ?? 'Lingkungan Sekolah' }}</dd></div>
            <div class="font-bold text-navy-900 shrink-0"><dt class="sr-only">Jumlah</dt><dd>{{ $item->quantity }} {{ $item->unit }}</dd></div>
        </dl>
    </div>
</article>
