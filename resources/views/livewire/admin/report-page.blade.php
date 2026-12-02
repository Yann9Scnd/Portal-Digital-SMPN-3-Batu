<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($reports as $report)
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col justify-between space-y-4">
        <div>
            <h3 class="font-semibold text-navy-900">{{ $report['title'] }}</h3>
            <p class="text-xs text-slate-500 mt-1">{{ $report['desc'] }}</p>
        </div>

        @if(auth()->user()->canModule('laporan', 'export'))
        <div class="flex gap-2 pt-2 border-t border-slate-100">
            <a href="{{ route('admin.laporan.export', ['type' => $report['key'], 'format' => 'xlsx']) }}"
                class="flex-1 text-center px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-medium">
                Ekspor Excel (.xlsx)
            </a>
            <a href="{{ route('admin.laporan.export', ['type' => $report['key'], 'format' => 'pdf']) }}"
                class="flex-1 text-center px-3 py-2 rounded-lg bg-navy-900 hover:bg-navy-800 text-white text-xs font-medium">
                Ekspor PDF
            </a>
        </div>
        @else
        <div class="text-xs text-slate-400">Anda tidak memiliki izin ekspor.</div>
        @endif
    </div>
    @endforeach
</div>
