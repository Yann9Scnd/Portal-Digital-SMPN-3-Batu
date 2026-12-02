<div>
    <x-portal.section-header cat="labipa" subtitle="Inventaris alat praktikum sains.">
        <x-portal.search-input placeholder="Cari alat Lab IPA..." label="Cari alat Lab IPA" />
        <select wire:model.live="categoryFilter" aria-label="Filter kategori" class="px-3 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-navy-700">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)<option value="{{ $cat }}">{{ $cat }}</option>@endforeach
        </select>
    </x-portal.section-header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" wire:loading.class="opacity-60" wire:target="search,categoryFilter">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse($items as $item)
                <x-portal.item-card :item="$item" icon="fa-flask" fallback-label="Foto belum tersedia" ok-label="Siap Pakai" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">Belum ada data alat Lab IPA yang dipublikasikan.</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    </div>
</div>
