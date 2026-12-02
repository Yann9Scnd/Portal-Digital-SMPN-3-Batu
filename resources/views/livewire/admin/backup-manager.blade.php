<div class="space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="text-sm text-slate-600">
            <div>Disk Backup: <strong class="font-mono text-navy-900">{{ config('estiba.backup_disk') }}</strong></div>
            <div class="text-xs text-slate-500">Jadwal otomatis: Harian 02:00 WIB (retensi 14 hari) • Bulanan tgl 1 pukul 03:00 WIB (retensi 3 bulan).</div>
        </div>
        <button wire:click="runManualBackup" class="px-4 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-sm font-medium">
            Jalankan Backup Manual
        </button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Disk / Path</th>
                    <th class="px-4 py-3">Ukuran</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($backups as $b)
                <tr>
                    <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $b->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3 text-xs uppercase font-medium">{{ $b->type }}</td>
                    <td class="px-4 py-3 text-xs font-mono text-slate-700">{{ $b->disk }}: {{ $b->path }}</td>
                    <td class="px-4 py-3 text-xs">{{ $b->size_bytes ? number_format($b->size_bytes / 1024, 1).' KB' : '-' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $b->status === 'success' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $b->status === 'success' ? 'Berhasil' : 'Gagal' }}
                        </span>
                        @if($b->status === 'failed' && $b->message)
                            <div class="text-[11px] text-red-600 mt-0.5">{{ $b->message }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        @if($b->status === 'success')
                            <button wire:click="restoreBackup({{ $b->id }})" wire:confirm="Pulihkan database dan file dari backup ini? Data saat ini akan ditimpa." class="px-2.5 py-1 rounded border border-amber-300 text-amber-800 text-xs hover:bg-amber-50">
                                Restore
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada riwayat backup.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $backups->links() }}
</div>
