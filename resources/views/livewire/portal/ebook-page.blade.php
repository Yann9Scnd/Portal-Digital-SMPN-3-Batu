<div>
    <x-portal.section-header cat="ebook" subtitle="Koleksi buku digital dan materi belajar.">
        <x-portal.search-input placeholder="Cari judul atau penulis..." label="Cari E-Book" />
        <select wire:model.live="categoryFilter" aria-label="Filter kategori" class="px-3 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-navy-700">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)<option value="{{ $cat }}">{{ $cat }}</option>@endforeach
        </select>
        <select wire:model.live="classFilter" aria-label="Filter kelas" class="px-3 py-2.5 text-sm bg-white border border-slate-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-navy-700">
            <option value="">Semua Kelas</option>
            <option value="Umum">Umum</option>
            <option value="VII">Kelas VII</option>
            <option value="VIII">Kelas VIII</option>
            <option value="IX">Kelas IX</option>
        </select>
    </x-portal.section-header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" wire:loading.class="opacity-60" wire:target="search,categoryFilter,classFilter">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @forelse($ebooks as $ebook)
                <article class="bg-white rounded-2xl border border-slate-200 shadow-sm card-hover flex flex-col overflow-hidden">
                    @if($ebook->cover_file_id)
                        <img src="{{ route('media.show', $ebook->cover_file_id) }}" alt="Sampul {{ $ebook->title }}" loading="lazy" width="600" height="800" class="w-full aspect-[3/4] object-cover bg-slate-100">
                    @else
                        <div class="w-full aspect-[3/4] bg-gradient-to-br from-navy-900 to-navy-600 flex flex-col items-center justify-center gap-3 text-gold-400 px-6 text-center" role="img" aria-label="Sampul {{ $ebook->title }} belum tersedia">
                            <i class="fas fa-book-open text-5xl" aria-hidden="true"></i>
                            <span class="text-sm font-bold text-white leading-snug line-clamp-3">{{ $ebook->title }}</span>
                        </div>
                    @endif
                    <div class="p-4 flex flex-col flex-1">
                        <div class="flex items-center gap-1.5 text-[11px] font-semibold mb-2">
                            <span class="text-navy-700 bg-navy-50 px-2.5 py-1 rounded-full">{{ $ebook->target_class && $ebook->target_class !== 'Umum' ? 'Kelas '.$ebook->target_class : 'Umum' }}</span>
                            <span class="text-slate-600 truncate">{{ $ebook->category }}</span>
                        </div>
                        <h2 class="font-bold text-navy-900 text-sm leading-snug line-clamp-2 min-h-[2.5rem]">{{ $ebook->title }}</h2>
                        <p class="text-xs text-slate-500 mt-1 truncate">{{ $ebook->author }}@if($ebook->page_count) &middot; {{ $ebook->page_count }} hlm @endif</p>
                        <div class="mt-auto pt-4 grid grid-cols-2 gap-2">
                            @if($ebook->document_file_id && $ebook->allowsPreview())
                                <button wire:click="selectEbook({{ $ebook->id }}, true)" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2"><i class="fas fa-eye text-gold-400" aria-hidden="true"></i>Baca</button>
                            @else
                                <button wire:click="selectEbook({{ $ebook->id }}, false)" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2"><i class="fas fa-circle-info text-gold-400" aria-hidden="true"></i>Detail</button>
                            @endif
                            @if($ebook->document_file_id && $ebook->allowsDownload())
                                <a href="{{ route('media.show', ['mediaFile' => $ebook->document_file_id, 'download' => 1]) }}" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-navy-900 text-xs font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2"><i class="fas fa-download" aria-hidden="true"></i>Unduh</a>
                            @else
                                <button wire:click="selectEbook({{ $ebook->id }}, false)" class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg border border-slate-300 hover:bg-slate-50 text-navy-900 text-xs font-semibold focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-navy-700 focus-visible:ring-offset-2">Detail</button>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-sm text-slate-500">Belum ada E-Book yang dipublikasikan.</div>
            @endforelse
        </div>
        <div class="mt-8">{{ $ebooks->links() }}</div>
    </div>

    @if($selectedEbook)
        <div class="fixed inset-0 bg-navy-950/80 backdrop-blur-sm flex items-center justify-center z-50 p-3 sm:p-5" role="dialog" aria-modal="true" aria-labelledby="judul-ebook" wire:keydown.escape="$set('selectedEbookId', null)">
            <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[92vh]">
                <div class="bg-navy-900 px-5 py-4 flex items-center justify-between gap-3 text-white shrink-0">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gold-400">E-Book Perpustakaan</p>
                        <h2 id="judul-ebook" class="font-bold text-sm sm:text-base truncate">{{ $selectedEbook->title }}</h2>
                    </div>
                    <button wire:click="$set('selectedEbookId', null)" aria-label="Tutup" class="text-slate-300 hover:text-white p-2 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold-400"><i class="fas fa-times text-lg" aria-hidden="true"></i></button>
                </div>
                <div class="p-5 overflow-y-auto space-y-4 flex-grow">
                    <p class="text-sm text-slate-600">{{ $selectedEbook->author }} &middot; {{ $selectedEbook->category }} &middot; {{ $selectedEbook->target_class && $selectedEbook->target_class !== 'Umum' ? 'Kelas '.$selectedEbook->target_class : 'Umum' }}</p>
                    @if($selectedEbook->description)
                        <p class="text-sm text-slate-700 leading-relaxed">{{ $selectedEbook->description }}</p>
                    @endif
                    @if($showPreview && $selectedEbook->document_file_id && $selectedEbook->allowsPreview())
                        <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-100">
                            @if($selectedEbook->documentFile?->isPdf())
                                <iframe src="{{ route('media.show', $selectedEbook->document_file_id) }}" class="w-full h-[60vh] border-0" title="Pratinjau {{ $selectedEbook->title }}"></iframe>
                            @else
                                <p class="p-6 text-center text-sm text-slate-600">Pratinjau hanya mendukung PDF. Silakan unduh dokumen.</p>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="bg-slate-50 px-5 py-3.5 border-t border-slate-200 flex flex-wrap items-center justify-end gap-2 shrink-0">
                    @if($selectedEbook->external_url)
                        <a href="{{ $selectedEbook->external_url }}" target="_blank" rel="noopener noreferrer" class="border border-slate-300 hover:bg-white text-navy-900 text-xs font-semibold px-4 py-2 rounded-xl"><i class="fas fa-external-link-alt mr-1" aria-hidden="true"></i>Buka Tautan</a>
                    @endif
                    @if($selectedEbook->document_file_id && $selectedEbook->allowsDownload())
                        <a href="{{ route('media.show', ['mediaFile' => $selectedEbook->document_file_id, 'download' => 1]) }}" class="bg-gold-400 hover:bg-gold-500 text-navy-950 text-xs font-bold px-4 py-2 rounded-xl"><i class="fas fa-download mr-1" aria-hidden="true"></i>Unduh Dokumen</a>
                    @endif
                    <button wire:click="$set('selectedEbookId', null)" class="bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-semibold px-4 py-2 rounded-xl">Tutup</button>
                </div>
            </div>
        </div>
    @endif
</div>
