<div class="space-y-4">
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari alat Lab IPA..." class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <select wire:model.live="conditionFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
                <option value="">Semua Kondisi</option>
                <option value="baik">Baik</option>
                <option value="rusak_ringan">Rusak Ringan</option>
                <option value="rusak_berat">Rusak Berat</option>
            </select>
            @if(auth()->user()->isAdmin())
            <label class="inline-flex items-center gap-1.5 text-xs text-slate-600 px-2">
                <input type="checkbox" wire:model.live="showTrashed" class="rounded border-slate-300"> Sampah
            </label>
            @endif
        </div>
        @if(auth()->user()->canModule('labipa', 'create'))
        <button wire:click="create" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium">+ Tambah Alat Lab</button>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama Alat</th>
                    <th class="px-4 py-3">Jumlah</th>
                    <th class="px-4 py-3">Kondisi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($items as $item)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs">{{ $item->inventory_code }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $item->name }}</div>
                        <div class="text-xs text-slate-500">{{ $item->category }} • {{ $item->storage_location ?? $item->public_location ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $item->quantity }} {{ $item->unit }}</td>
                    <td class="px-4 py-3 text-xs">{{ str_replace('_', ' ', ucfirst($item->condition)) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $item->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($item->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                            {{ ucfirst($item->status) }}
                        </span>
                        @if(! $showTrashed && $item->latestDraftRevision())
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] border border-amber-200">Revisi Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                        @if($showTrashed)
                            <button wire:click="restore({{ $item->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Pulihkan</button>
                        @else
                            @if(auth()->user()->canModule('labipa', 'update'))
                                <button wire:click="edit({{ $item->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Edit</button>
                            @endif
                            @if(auth()->user()->canModule('labipa', 'publish') && ($item->status !== 'published' || $item->latestDraftRevision()))
                                <button wire:click="publish({{ $item->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Publikasi</button>
                            @endif
                            @if(auth()->user()->canModule('labipa', 'archive') && $item->status !== 'archived')
                                <button wire:click="archive({{ $item->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Arsip</button>
                            @endif
                            @if(auth()->user()->canModule('labipa', 'delete'))
                                <button wire:click="delete({{ $item->id }})" wire:confirm="Hapus alat ini?" class="px-2.5 py-1 rounded text-red-600 border border-red-200 text-xs">Hapus</button>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data alat Lab IPA.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}

    @if($showForm)
    <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-lg w-full p-5 max-h-[90vh] overflow-y-auto space-y-4">
            <h3 class="font-semibold text-navy-900">{{ $editingId ? 'Edit Alat Lab IPA' : 'Tambah Alat Lab IPA' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kode Inventaris</label>
                        <input wire:model="inventory_code" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        @error('inventory_code') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                        <input wire:model="category" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Alat</label>
                    <input wire:model="name" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Jumlah</label>
                        <input wire:model="quantity" type="number" min="0" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Satuan</label>
                        <input wire:model="unit" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kondisi</label>
                        <select wire:model="condition" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi Umum (Publik)</label>
                        <input wire:model="public_location" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi Penyimpanan (Internal)</label>
                        <input wire:model="storage_location" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Pemeliharaan (Internal)</label>
                    <textarea wire:model="maintenance_notes" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Foto (JPG/PNG, maks 10MB)</label>
                    <input wire:model="photo" type="file" class="w-full text-xs">
                    @error('photo') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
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
