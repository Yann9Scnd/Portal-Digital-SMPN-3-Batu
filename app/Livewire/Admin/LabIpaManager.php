<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\LaboratoryItem;
use App\Services\MediaUploadService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen Lab IPA — ESTIBA Backend')]
class LabIpaManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $conditionFilter = '';

    public bool $showTrashed = false;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $inventory_code = '';

    public string $name = '';

    public string $category = 'Alat Praktikum';

    public int $quantity = 1;

    public string $unit = 'Unit';

    public string $condition = 'baik';

    public ?string $public_location = 'Laboratorium IPA';

    public ?string $storage_location = null;

    public ?string $description = null;

    public ?string $maintenance_notes = null;

    public $photo;

    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'view'), 403);
    }

    public function create(): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'create'), 403);
        $this->reset(['editingId', 'inventory_code', 'name', 'storage_location', 'description', 'maintenance_notes', 'photo']);
        $this->category = 'Alat Praktikum';
        $this->quantity = 1;
        $this->unit = 'Unit';
        $this->condition = 'baik';
        $this->public_location = 'Laboratorium IPA';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'update'), 403);
        $item = LaboratoryItem::findOrFail($id);
        $draft = $item->latestDraftRevision();
        $data = $draft ? $draft->payload : $item->toArray();

        $this->editingId = $item->id;
        $this->inventory_code = $data['inventory_code'] ?? '';
        $this->name = $data['name'] ?? '';
        $this->category = $data['category'] ?? 'Alat Praktikum';
        $this->quantity = (int) ($data['quantity'] ?? 1);
        $this->unit = $data['unit'] ?? 'Unit';
        $this->condition = $data['condition'] ?? 'baik';
        $this->public_location = $data['public_location'] ?? 'Laboratorium IPA';
        $this->storage_location = $data['storage_location'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->maintenance_notes = $data['maintenance_notes'] ?? null;
        $this->photo = null;
        $this->showForm = true;
    }

    public function save(MediaUploadService $uploader): void
    {
        $isNew = $this->editingId === null;
        abort_unless(auth()->user()->canModule('labipa', $isNew ? 'create' : 'update'), 403);

        $uniqueRule = 'unique:laboratory_items,inventory_code'.($this->editingId ? ','.$this->editingId : '');
        $validated = $this->validate([
            'inventory_code' => ['required', 'string', 'max:60', $uniqueRule],
            'name' => ['required', 'string', 'max:200'],
            'category' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:40'],
            'condition' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'public_location' => ['nullable', 'string', 'max:150'],
            'storage_location' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'maintenance_notes' => ['nullable', 'string'],
            'photo' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png'],
        ]);

        unset($validated['photo']);

        if ($this->photo) {
            $media = $uploader->store($this->photo, 'lab_photo');
            $validated['photo_file_id'] = $media->id;
        }

        $item = $isNew ? new LaboratoryItem : LaboratoryItem::findOrFail($this->editingId);
        $result = $item->saveWithWorkflow($validated, auth()->id());

        ActivityLog::record(
            $isNew ? 'create' : ($result === 'revision_draft' ? 'create_revision' : 'update'),
            'labipa',
            ($isNew ? 'Menambah' : 'Mengubah')." alat Lab IPA: {$validated['name']}",
            $item
        );

        $this->showForm = false;
        session()->flash('status', $result === 'revision_draft'
            ? 'Revisi draft disimpan. Versi publik tetap tampil sampai dipublikasikan.'
            : 'Data alat Lab IPA berhasil disimpan.');
    }

    public function publish(int $id): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'publish'), 403);
        $item = LaboratoryItem::findOrFail($id);
        $item->publish(auth()->id());
        ActivityLog::record('publish', 'labipa', "Mempublikasikan alat Lab IPA: {$item->name}", $item);
        session()->flash('status', 'Alat Lab IPA dipublikasikan.');
    }

    public function archive(int $id): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'archive'), 403);
        $item = LaboratoryItem::findOrFail($id);
        $item->archive(auth()->id());
        ActivityLog::record('archive', 'labipa', "Mengarsipkan alat Lab IPA: {$item->name}", $item);
        session()->flash('status', 'Alat Lab IPA diarsipkan.');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->canModule('labipa', 'delete'), 403);
        $item = LaboratoryItem::findOrFail($id);
        $item->delete();
        ActivityLog::record('delete', 'labipa', "Menghapus alat Lab IPA: {$item->name}", $item);
        session()->flash('status', 'Alat Lab IPA dihapus.');
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $item = LaboratoryItem::onlyTrashed()->findOrFail($id);
        $item->restore();
        ActivityLog::record('restore', 'labipa', "Memulihkan alat Lab IPA: {$item->name}", $item);
        session()->flash('status', 'Alat Lab IPA dipulihkan.');
    }

    public function render()
    {
        $items = LaboratoryItem::with('photoFile')
            ->when($this->showTrashed, fn ($q) => $q->onlyTrashed())
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('inventory_code', 'like', "%{$this->search}%"))
            ->when($this->conditionFilter, fn ($q) => $q->where('condition', $this->conditionFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.lab-ipa-manager', [
            'items' => $items,
        ])->layoutData(['header' => 'Manajemen Laboratorium IPA']);
    }
}
