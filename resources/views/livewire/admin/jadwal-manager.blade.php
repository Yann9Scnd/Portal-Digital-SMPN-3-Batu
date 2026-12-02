<div class="space-y-4">
    <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
        <div class="flex flex-wrap gap-2">
            <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari jadwal..." class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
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
        @if(auth()->user()->canModule('jadwal', 'create'))
        <button wire:click="create" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium">+ Tambah Jadwal</button>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kegiatan</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Lokasi</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($events as $event)
                <tr>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $event->title }}</div>
                        <div class="text-xs text-slate-500">{{ $event->category }}</div>
                    </td>
                    <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">
                        {{ $event->start_date->format('d M Y') }}
                        @if($event->start_time) <div>{{ substr($event->start_time, 0, 5) }} WIB</div> @endif
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $event->location ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $event->status === 'published' ? 'bg-emerald-100 text-emerald-700' : ($event->status === 'draft' ? 'bg-amber-100 text-amber-700' : 'bg-slate-200 text-slate-600') }}">
                            {{ ucfirst($event->status) }}
                        </span>
                        @if(! $showTrashed && $event->latestDraftRevision())
                            <span class="ml-1 px-1.5 py-0.5 rounded bg-amber-50 text-amber-700 text-[10px] border border-amber-200">Revisi Draft</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right space-x-1 whitespace-nowrap">
                        @if($showTrashed)
                            <button wire:click="restore({{ $event->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Pulihkan</button>
                        @else
                            @if(auth()->user()->canModule('jadwal', 'update'))
                                <button wire:click="edit({{ $event->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Edit</button>
                            @endif
                            @if(auth()->user()->canModule('jadwal', 'publish') && ($event->status !== 'published' || $event->latestDraftRevision()))
                                <button wire:click="publish({{ $event->id }})" class="px-2.5 py-1 rounded bg-emerald-600 text-white text-xs">Publikasi</button>
                            @endif
                            @if(auth()->user()->canModule('jadwal', 'archive') && $event->status !== 'archived')
                                <button wire:click="archive({{ $event->id }})" class="px-2.5 py-1 rounded border border-slate-300 text-xs">Arsip</button>
                            @endif
                            @if(auth()->user()->canModule('jadwal', 'delete'))
                                <button wire:click="delete({{ $event->id }})" wire:confirm="Hapus jadwal ini?" class="px-2.5 py-1 rounded text-red-600 border border-red-200 text-xs">Hapus</button>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-500">Belum ada data jadwal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $events->links() }}

    @if($showForm)
    <div class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl max-w-lg w-full p-5 max-h-[90vh] overflow-y-auto space-y-4">
            <h3 class="font-semibold text-navy-900">{{ $editingId ? 'Edit Jadwal' : 'Tambah Jadwal' }}</h3>
            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Judul Kegiatan</label>
                    <input wire:model="title" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    @error('title') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                        <input wire:model="category" type="text" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi</label>
                        <input wire:model="location" type="text" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                        <input wire:model="start_date" type="date" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                        <input wire:model="end_date" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Waktu Mulai</label>
                        <input wire:model="start_time" type="time" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-700 mb-1">Waktu Selesai</label>
                        <input wire:model="end_time" type="time" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
                    <textarea wire:model="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">Lampiran (PDF/DOC/JPG/PNG, maks 10MB)</label>
                    <input wire:model="attachment" type="file" class="w-full text-xs">
                    @error('attachment') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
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
