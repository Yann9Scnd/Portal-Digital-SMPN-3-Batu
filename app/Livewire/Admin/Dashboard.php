<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\BackupLog;
use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\SchoolEvent;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Dashboard — ESTIBA Backend')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $counts = [
            'jadwal' => $user->canModule('jadwal', 'view') ? SchoolEvent::count() : null,
            'ebook' => $user->canModule('ebook', 'view') ? Ebook::count() : null,
            'sarpras' => $user->canModule('sarpras', 'view') ? Facility::count() : null,
            'labipa' => $user->canModule('labipa', 'view') ? LaboratoryItem::count() : null,
        ];

        $statusSummary = [
            'draft' => SchoolEvent::draft()->count()
                + Ebook::draft()->count()
                + Facility::draft()->count()
                + LaboratoryItem::draft()->count(),
            'published' => SchoolEvent::published()->count()
                + Ebook::published()->count()
                + Facility::published()->count()
                + LaboratoryItem::published()->count(),
            'archived' => SchoolEvent::archived()->count()
                + Ebook::archived()->count()
                + Facility::archived()->count()
                + LaboratoryItem::archived()->count(),
        ];

        $conditionSummary = [
            'baik' => Facility::where('condition', 'baik')->count() + LaboratoryItem::where('condition', 'baik')->count(),
            'rusak_ringan' => Facility::where('condition', 'rusak_ringan')->count() + LaboratoryItem::where('condition', 'rusak_ringan')->count(),
            'rusak_berat' => Facility::where('condition', 'rusak_berat')->count() + LaboratoryItem::where('condition', 'rusak_berat')->count(),
        ];

        $recentLogs = ActivityLog::with('user')->latest('created_at')->limit(8)->get();
        $lastBackup = BackupLog::latest()->first();

        return view('livewire.admin.dashboard', [
            'counts' => $counts,
            'statusSummary' => $statusSummary,
            'conditionSummary' => $conditionSummary,
            'recentLogs' => $recentLogs,
            'lastBackup' => $lastBackup,
        ])->layoutData(['header' => 'Dashboard']);
    }
}
