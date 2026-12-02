<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\SchoolEvent;
use App\Services\MediaUploadService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Jadwal — ESTIBA Backend')]
class JadwalManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public bool $showTrashed = false;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $category = 'Akademik';

    public string $start_date = '';

    public ?string $end_date = null;

    public ?string $start_time = null;

    public ?string $end_time = null;

    public ?string $location = null;

    public ?string $description = null;

    public $attachment;

    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'view'), 403);
    }

    public function create(): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'create'), 403);
        $this->reset(['editingId', 'title', 'end_date', 'start_time', 'end_time', 'location', 'description', 'attachment']);
        $this->category = 'Akademik';
        $this->start_date = now()->toDateString();
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'update'), 403);
        $event = SchoolEvent::findOrFail($id);
        $draft = $event->latestDraftRevision();
        $data = $draft ? $draft->payload : $event->toArray();

        $this->editingId = $event->id;
        $this->title = $data['title'] ?? '';
        $this->category = $data['category'] ?? 'Akademik';
        $this->start_date = substr((string) ($data['start_date'] ?? ''), 0, 10);
        $this->end_date = ! empty($data['end_date']) ? substr((string) $data['end_date'], 0, 10) : null;
        $this->start_time = $data['start_time'] ?? null;
        $this->end_time = $data['end_time'] ?? null;
        $this->location = $data['location'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->attachment = null;
        $this->showForm = true;
    }

    public function save(MediaUploadService $uploader): void
    {
        $isNew = $this->editingId === null;
        abort_unless(auth()->user()->canModule('jadwal', $isNew ? 'create' : 'update'), 403);

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'location' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,jpg,jpeg,png'],
        ]);

        unset($validated['attachment']);

        if ($this->attachment) {
            $media = $uploader->store($this->attachment, 'event_attachment');
            $validated['attachment_id'] = $media->id;
        }

        $event = $isNew ? new SchoolEvent : SchoolEvent::findOrFail($this->editingId);
        $result = $event->saveWithWorkflow($validated, auth()->id());

        ActivityLog::record(
            $isNew ? 'create' : ($result === 'revision_draft' ? 'create_revision' : 'update'),
            'jadwal',
            ($isNew ? 'Menambah' : 'Mengubah')." jadwal: {$validated['title']}",
            $event
        );

        $this->showForm = false;
        session()->flash('status', $result === 'revision_draft'
            ? 'Revisi draft disimpan. Versi publik tetap tampil sampai dipublikasikan.'
            : 'Jadwal berhasil disimpan.');
    }

    public function publish(int $id): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'publish'), 403);
        $event = SchoolEvent::findOrFail($id);
        $event->publish(auth()->id());
        ActivityLog::record('publish', 'jadwal', "Mempublikasikan jadwal: {$event->title}", $event);
        session()->flash('status', 'Jadwal dipublikasikan.');
    }

    public function archive(int $id): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'archive'), 403);
        $event = SchoolEvent::findOrFail($id);
        $event->archive(auth()->id());
        ActivityLog::record('archive', 'jadwal', "Mengarsipkan jadwal: {$event->title}", $event);
        session()->flash('status', 'Jadwal diarsipkan.');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->canModule('jadwal', 'delete'), 403);
        $event = SchoolEvent::findOrFail($id);
        $event->delete();
        ActivityLog::record('delete', 'jadwal', "Menghapus (soft delete) jadwal: {$event->title}", $event);
        session()->flash('status', 'Jadwal dipindahkan ke arsip hapus.');
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $event = SchoolEvent::onlyTrashed()->findOrFail($id);
        $event->restore();
        ActivityLog::record('restore', 'jadwal', "Memulihkan jadwal: {$event->title}", $event);
        session()->flash('status', 'Jadwal berhasil dipulihkan.');
    }

    public function render()
    {
        $query = SchoolEvent::query()
            ->when($this->showTrashed, fn ($q) => $q->onlyTrashed())
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->orderByDesc('start_date');

        return view('livewire.admin.jadwal-manager', [
            'events' => $query->paginate(10),
        ])->layoutData(['header' => 'Manajemen Jadwal Sekolah']);
    }
}
