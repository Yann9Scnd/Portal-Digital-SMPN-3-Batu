<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @if($counts['jadwal'] !== null)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Jadwal Sekolah</div>
            <div class="mt-2 text-2xl font-bold text-navy-900">{{ $counts['jadwal'] }}</div>
        </div>
        @endif
        @if($counts['ebook'] !== null)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Koleksi E-Book</div>
            <div class="mt-2 text-2xl font-bold text-navy-900">{{ $counts['ebook'] }}</div>
        </div>
        @endif
        @if($counts['sarpras'] !== null)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Sarana Prasarana</div>
            <div class="mt-2 text-2xl font-bold text-navy-900">{{ $counts['sarpras'] }}</div>
        </div>
        @endif
        @if($counts['labipa'] !== null)
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-sm">
            <div class="text-xs font-medium text-slate-500 uppercase">Alat Lab IPA</div>
            <div class="mt-2 text-2xl font-bold text-navy-900">{{ $counts['labipa'] }}</div>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <h2 class="font-semibold text-navy-900 text-sm mb-3">Status Konten</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-600">Draft</span><span class="font-semibold text-amber-600">{{ $statusSummary['draft'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Published</span><span class="font-semibold text-emerald-600">{{ $statusSummary['published'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Archived</span><span class="font-semibold text-slate-500">{{ $statusSummary['archived'] }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <h2 class="font-semibold text-navy-900 text-sm mb-3">Kondisi Inventaris</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between"><span class="text-slate-600">Baik</span><span class="font-semibold text-emerald-600">{{ $conditionSummary['baik'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Rusak Ringan</span><span class="font-semibold text-amber-600">{{ $conditionSummary['rusak_ringan'] }}</span></div>
                <div class="flex justify-between"><span class="text-slate-600">Rusak Berat</span><span class="font-semibold text-red-600">{{ $conditionSummary['rusak_berat'] }}</span></div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-sm">
            <h2 class="font-semibold text-navy-900 text-sm mb-3">Backup Terakhir</h2>
            @if($lastBackup)
                <div class="text-sm space-y-1">
                    <div class="font-medium text-slate-800">{{ strtoupper($lastBackup->type) }} — {{ $lastBackup->status === 'success' ? 'Berhasil' : 'Gagal' }}</div>
                    <div class="text-xs text-slate-500">{{ $lastBackup->created_at->format('d M Y H:i') }} WIB</div>
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada riwayat backup.</p>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="font-semibold text-navy-900 text-sm">Aktivitas Terbaru</h2>
            <a href="{{ route('admin.audit') }}" class="text-xs font-medium text-navy-700 hover:underline">Lihat semua</a>
        </div>
        <div class="divide-y divide-slate-100">
            @forelse($recentLogs as $log)
                <div class="px-5 py-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 text-sm">
                    <div>
                        <span class="font-medium text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</span>
                        <span class="text-slate-600">— {{ $log->summary ?? $log->action }}</span>
                    </div>
                    <div class="text-xs text-slate-400">{{ $log->created_at->format('d/m/Y H:i') }}</div>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</div>
            @endforelse
        </div>
    </div>
</div>
