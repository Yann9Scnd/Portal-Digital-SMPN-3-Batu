<div class="space-y-4">
    <div class="flex flex-col sm:flex-row gap-3">
        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari aktivitas..."
            class="w-full sm:w-72 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm">
        <select wire:model.live="moduleFilter" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm">
            <option value="">Semua Modul</option>
            <option value="auth">Auth</option>
            <option value="jadwal">Jadwal</option>
            <option value="ebook">E-Book</option>
            <option value="sarpras">Sarpras</option>
            <option value="labipa">Lab IPA</option>
            <option value="pengguna">Pengguna</option>
            <option value="laporan">Laporan</option>
            <option value="backup">Backup</option>
        </select>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pengguna</th>
                    <th class="px-4 py-3">Modul</th>
                    <th class="px-4 py-3">Aksi</th>
                    <th class="px-4 py-3">Ringkasan</th>
                    <th class="px-4 py-3">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($logs as $log)
                <tr>
                    <td class="px-4 py-2.5 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td class="px-4 py-2.5 font-medium text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</td>
                    <td class="px-4 py-2.5"><span class="px-2 py-0.5 rounded bg-slate-100 text-xs">{{ $log->module }}</span></td>
                    <td class="px-4 py-2.5 text-xs font-mono">{{ $log->action }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $log->summary }}</td>
                    <td class="px-4 py-2.5 text-xs text-slate-400">{{ $log->ip_address }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada log.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $logs->links() }}
</div>
