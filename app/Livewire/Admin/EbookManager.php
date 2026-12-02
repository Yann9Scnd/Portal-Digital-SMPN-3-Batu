<?php

namespace App\Livewire\Admin;

use App\Models\ActivityLog;
use App\Models\Ebook;
use App\Services\MediaUploadService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
#[Title('Manajemen E-Book — ESTIBA Backend')]
class EbookManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public bool $showTrashed = false;

    public bool $showForm = false;

    public ?int $editingId = null;

    public string $title = '';

    public string $author = '';

    public string $category = 'Umum';

    public ?string $target_class = 'Umum';

    public ?int $page_count = null;

    public string $access_mode = 'preview_and_download';

    public ?string $external_url = null;

    public ?string $description = null;

    public $cover;

    public $document;

    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'view'), 403);
    }

    public function create(): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'create'), 403);
        $this->reset(['editingId', 'title', 'author', 'page_count', 'external_url', 'description', 'cover', 'document']);
        $this->category = 'Umum';
        $this->target_class = 'Umum';
        $this->access_mode = 'preview_and_download';
        $this->showForm = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'update'), 403);
        $ebook = Ebook::findOrFail($id);
        $draft = $ebook->latestDraftRevision();
        $data = $draft ? $draft->payload : $ebook->toArray();

        $this->editingId = $ebook->id;
        $this->title = $data['title'] ?? '';
        $this->author = $data['author'] ?? '';
        $this->category = $data['category'] ?? 'Umum';
        $this->target_class = $data['target_class'] ?? 'Umum';
        $this->page_count = $data['page_count'] ?? null;
        $this->access_mode = $data['access_mode'] ?? 'preview_and_download';
        $this->external_url = $data['external_url'] ?? null;
        $this->description = $data['description'] ?? null;
        $this->cover = null;
        $this->document = null;
        $this->showForm = true;
    }

    public function save(MediaUploadService $uploader): void
    {
        $isNew = $this->editingId === null;
        abort_unless(auth()->user()->canModule('ebook', $isNew ? 'create' : 'update'), 403);

        $validated = $this->validate([
            'title' => ['required', 'string', 'max:200'],
            'author' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'target_class' => ['nullable', 'string', 'max:40'],
            'page_count' => ['nullable', 'integer', 'min:1'],
            'access_mode' => ['required', 'in:preview_only,download_only,preview_and_download'],
            'external_url' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
            'cover' => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png'],
            'document' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx'],
        ]);

        unset($validated['cover'], $validated['document']);

        if ($this->cover) {
            $media = $uploader->store($this->cover, 'ebook_cover');
            $validated['cover_file_id'] = $media->id;
        }
        if ($this->document) {
            $media = $uploader->store($this->document, 'ebook_file');
            $validated['document_file_id'] = $media->id;
        }

        $ebook = $isNew ? new Ebook : Ebook::findOrFail($this->editingId);
        $result = $ebook->saveWithWorkflow($validated, auth()->id());

        ActivityLog::record(
            $isNew ? 'create' : ($result === 'revision_draft' ? 'create_revision' : 'update'),
            'ebook',
            ($isNew ? 'Menambah' : 'Mengubah')." E-Book: {$validated['title']}",
            $ebook
        );

        $this->showForm = false;
        session()->flash('status', $result === 'revision_draft'
            ? 'Revisi draft disimpan. Versi publik tetap tampil sampai dipublikasikan.'
            : 'E-Book berhasil disimpan.');
    }

    public function publish(int $id): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'publish'), 403);
        $ebook = Ebook::findOrFail($id);
        $ebook->publish(auth()->id());
        ActivityLog::record('publish', 'ebook', "Mempublikasikan E-Book: {$ebook->title}", $ebook);
        session()->flash('status', 'E-Book dipublikasikan.');
    }

    public function archive(int $id): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'archive'), 403);
        $ebook = Ebook::findOrFail($id);
        $ebook->archive(auth()->id());
        ActivityLog::record('archive', 'ebook', "Mengarsipkan E-Book: {$ebook->title}", $ebook);
        session()->flash('status', 'E-Book diarsipkan.');
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()->canModule('ebook', 'delete'), 403);
        $ebook = Ebook::findOrFail($id);
        $ebook->delete();
        ActivityLog::record('delete', 'ebook', "Menghapus E-Book: {$ebook->title}", $ebook);
        session()->flash('status', 'E-Book dihapus.');
    }

    public function restore(int $id): void
    {
        abort_unless(auth()->user()->isAdmin(), 403);
        $ebook = Ebook::onlyTrashed()->findOrFail($id);
        $ebook->restore();
        ActivityLog::record('restore', 'ebook', "Memulihkan E-Book: {$ebook->title}", $ebook);
        session()->flash('status', 'E-Book dipulihkan.');
    }

    public function render()
    {
        $ebooks = Ebook::with(['coverFile', 'documentFile'])
            ->when($this->showTrashed, fn ($q) => $q->onlyTrashed())
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%")->orWhere('author', 'like', "%{$this->search}%"))
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.admin.ebook-manager', [
            'ebooks' => $ebooks,
        ])->layoutData(['header' => 'Manajemen E-Book Perpustakaan']);
    }
}
