<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\Facility;
use App\Services\MediaUploadService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Sarpras — ESTIBA Backend')]
class SarprasManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $conditionFilter = '';

    public bool $showTrashed = false;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $inventory_code = '';

    public string $name = '';

    public string $category = 'Ruang & Gedung';

    public ?string $public_location = null;

    public ?string $specific_location = null;

    public int $quantity = 1;

    public string $unit = 'Unit';

    public string $condition = 'baik';

    public ?string $description = null;

    public ?string $internal_notes = null;

    public ?string $maintenance_history = null;

    public $photo;

    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'view'), 403);
    }

    public function create(): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'create'), 403);
        $this->reset(['editingId', 'inventory_code', 'name', 'public_location', 'specific_location', 'description', 'internal_notes', 'maintenance_history', 'photo']);
        $this->category = 'Ruang & Gedung';
        $this->quantity = 1;
        $this->unit = 'Unit';
        $this->condition = 'baik';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'update'), 403);
        $item = Facility::findOrFail($id);
        $draft = $item->latestDraftRevision();
        $data = $draft ? $draft->payload : $item->toArray();

        $this->editingId = $item->id;
        $this->inventory_code = $data['inventory_code'] ?? '';
        $this->name = $data['name'] ?? '';
        $this->category = $data['category'] ?? 'Ruang & Gedung';
        $this->public_location = $data['public_location'] ?? null;
        $this->specific_location = $data['specific_location'] ?? null;
        $this->quantity = (int) ($data['quantity'] ?? 1);
        $this->unit = $data['unit'] ?? 'Unit';
        $this->condition = $data['condition'] ?? 'baik';
        $this->description = $data['description'] ?? null;
        $this->internal_notes = $data['internal_notes'] ?? null;
        $this->maintenance_history = $data['maintenance_history'] ?? null;
        $this->photo = null;
        $this->showForm = true;
    }

    public function save(MediaUploadService $uploader): void
    {
        $isNew = $this->editingId === null;
        abort_unless(auth()->user()->canModule('sarpras', $isNew ? 'create' : 'update'), 403);

        $uniqueRule = 'unique:facilities,inventory_code'.($this->editingId ? ','.$this->editingId : '');
        $validated = $this->validate([
            'inventory_code' => ['required', 'string', 'max:60', $uniqueRule],
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'public_location' => ['nullable', 'string', 'max:150'],
            'specific_location' => ['nullable', 'string', 'max:150'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:40'],
            'condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'description' => ['nullable', 'string'],
            'internal_notes' => ['nullable', 'string'],
            'maintenance_history' => ['nullable', 'string'],
            'photo' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png'],
        ]);

        unset($validated['photo']);

        if ($this->photo) {
            $media = $uploader->store($this->photo, 'facility_photo');
            $validated['photo_file_id'] = $media->id;
        }

        $item = $isNew ? new Facility : Facility::findOrFail($this->editingId);
        $result = $item->saveWithWorkflow($validated, auth()->id());

        ActivityLog::record(
            $isNew ? 'create' : ($result === 'revision_draft' ? 'create_revision' : 'update'),
            'sarpras',
            ($isNew ? 'Menambah' : 'Mengubah')." sarpras: {$validated['name']}",
            $item
        );

        $this->showForm = false;
        session()->flash('status', $result === 'revision_draft'
            ? 'Revisi draft disimpan. Versi publik tetap tampil sampai dipublikasikan.'
            : 'Data sarpras berhasil disimpan.');
    }

    public function publish(int $id): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'publish'), 403);
        $item = Facility::findOrFail($id);
        $item->publish(auth()->id());
        ActivityLog::record('publish', 'sarpras', "Mempublikasikan sarpras: {$item->name}", $item);
        session()->flash('status', 'Sarpras dipublikasikan.');
    }

    public function archive(int $id): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'archive'), 403);
        $item = Facility::findOrFail($id);
        $item->archive(auth()->id());
        ActivityLog::record('archive', 'sarpras', "Mengarsipkan sarpras: {$item->name}", $item);
        session()->flash('status', 'Sarpras diarsipkan.');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->canModule('sarpras', 'delete'), 403);
        $item = Facility::findOrFail($id);
        $item->delete();
        ActivityLog::record('delete', 'sarpras', "Menghapus sarpras: {$item->name}", $item);
        session()->flash('status', 'Sarpras dihapus.');
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $item = Facility::onlyTrashed()->findOrFail($id);
        $item->restore();
        ActivityLog::record('restore', 'sarpras', "Memulihkan sarpras: {$item->name}", $item);
        session()->flash('status', 'Sarpras dipulihkan.');
    }

    public function render()
    {
        $items = Facility::with('photoFile')
            ->when($this->showTrashed, fn ($q) => $q->onlyTrashed())
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('inventory_code', 'like', "%{$this->search}%"))
            ->when($this->conditionFilter, fn ($q) => $q->where('condition', $this->conditionFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.sarpras-manager', [
            'items' => $items,
        ])->layoutData(['header' => 'Manajemen Sarana Prasarana']);
    }
}
