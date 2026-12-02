<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Audit Log — ESTIBA Backend')]
class AuditLogViewer extends Component
{
    use WithPagination;

    public string $moduleFilter = '';

    public string $search = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $logs = ActivityLog::with('user')
            ->when($this->moduleFilter, fn ($q) => $q->where('module', $this->moduleFilter))
            ->when($this->search, fn ($q) => $q->where('summary', 'like', "%{$this->search}%")->orWhere('action', 'like', "%{$this->search}%"))
            ->latest('created_at')
            ->paginate(20);

        return view('livewire.admin.audit-log-viewer', [
            'logs' => $logs,
        ])->layoutData(['header' => 'Audit Log Aktivitas']);
    }
}
