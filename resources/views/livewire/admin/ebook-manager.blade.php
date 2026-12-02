<div class="space-y-4">
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari E-Book..." class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <select wire:model.live="statusFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua Status</option>
                <option value="draft">Draft</option>
                <option value="published">Published</option>
                <option value="archived">Archived</option>
            </select>
            @if(auth()->user()->isAdmin())
            <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 px-2">
                <input type="checkbox" wire:model.live="showTrashed" class="rounded border-slate-300"> Sampah
            </label>
            @endif
        </div>
        @if(auth()->user()->canModule('ebook', 'create'))
        <button wire:click="create" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium">+ Tambah E-Book</button>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Judul & Penulis</th>
                    <th class="px-4 py-3">Kategori / Kelas</th>
                    <th class="px-4 py-3">Mode Akses</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($ebooks as $ebook)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $ebook->title }}</div>
                        <div class="text-xs text-slate-500">{{ $ebook->author }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600">{{ $ebook->category }} • Kelas {{ $ebook->target_class ?? '-' }}</td>
                    <td class="px-4 py-3 text-xs font-mono">{{ $ebook->access_mode }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $ebook->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($ebook->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                            {{ ucfirst($ebook->status) }}
                        </span>
                        @if(! $showTrashed && $ebook->latestDraftRevision())
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] border border-amber-200">Revisi Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                        @if($showTrashed)
                            <button wire:click="restore({{ $ebook->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Pulihkan</button>
                        @else
                            @if(auth()->user()->canModule('ebook', 'update'))
                                <button wire:click="edit({{ $ebook->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Edit</button>
                            @endif
                            @if(auth()->user()->canModule('ebook', 'publish') && ($ebook->status !== 'published' || $ebook->latestDraftRevision()))
                                <button wire:click="publish({{ $ebook->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Publikasi</button>
                            @endif
                            @if(auth()->user()->canModule('ebook', 'archive') && $ebook->status !== 'archived')
                                <button wire:click="archive({{ $ebook->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Arsip</button>
                            @endif
                            @if(auth()->user()->canModule('ebook', 'delete'))
                                <button wire:click="delete({{ $ebook->id }})" wire:confirm="Hapus E-Book ini?" class="px-2.5 py-1 rounded text-red-600 border border-red-200 text-xs">Hapus</button>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data E-Book.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $ebooks->links() }}

    @if($showForm)
    <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-lg w-full p-5 max-h-[90vh] overflow-y-auto space-y-4">
            <h3 class="font-semibold text-navy-900">{{ $editingId ? 'Edit E-Book' : 'Tambah E-Book' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Judul Buku</label>
                    <input wire:model="title" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Penulis</label>
                    <input wire:model="author" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                        <input wire:model="category" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kelas</label>
                        <select wire:model="target_class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="Umum">Umum</option>
                            <option value="VII">VII</option>
                            <option value="VIII">VIII</option>
                            <option value="IX">IX</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Halaman</label>
                        <input wire:model="page_count" type="number" min="1" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Mode Akses</label>
                    <select wire:model="access_mode" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="preview_and_download">Preview & Download</option>
                        <option value="preview_only">Hanya Preview</option>
                        <option value="download_only">Hanya Download</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Tautan Eksternal (opsional)</label>
                    <input wire:model="external_url" type="url" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea wire:model="description" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Cover (JPG/PNG)</label>
                        <input wire:model="cover" type="file" class="w-full text-xs">
                        @error('cover') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Dokumen (PDF/DOC/DOCX)</label>
                        <input wire:model="document" type="file" class="w-full text-xs">
                        @error('document') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('showForm', false)" class="px-3.5 py-2 rounded-lg border border-slate-300 text-sm">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-navy-900 text-white text-sm font-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
