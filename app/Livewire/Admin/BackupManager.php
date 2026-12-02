<?php

namespace App\Livewire\Admin;

use App\Models\BackupLog;
use App\Services\BackupService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Backup & Restore — ESTIBA Backend')]
class BackupManager extends Component
{
    use WithPagination;

    public function mount(): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
    }

    public function runManualBackup(BackupService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $log = $service->runBackup('manual', auth()->id());

        if ($log->status === 'success') {
            session()->flash('status', "Backup manual berhasil ({$log->path}).");
        } else {
            session()->flash('status', "Backup gagal: {$log->message}");
        }
    }

    public function restoreBackup(int $id, BackupService $service): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $log = BackupLog::findOrFail($id);

        try {
            $service->restore($log, auth()->id());
            session()->flash('status', "Restore dari backup #{$log->id} berhasil.");
        } catch (\Throwable $e) {
            session()->flash('status', "Restore gagal: {$e->getMessage()}");
        }
    }

    public function render()
    {
        $backups = BackupLog::with('triggerUser')->latest()->paginate(12);

        return view('livewire.admin.backup-manager', [
            'backups' => $backups,
        ])->layoutData(['header' => 'Backup & Disaster Recovery']);
    }
}
