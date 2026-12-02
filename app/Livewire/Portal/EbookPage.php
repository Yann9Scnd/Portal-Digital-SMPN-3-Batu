<?php

namespace App\Livewire\Portal;

use App\Models\Ebook;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.portal')]
#[Title('Perpustakaan E-Book — ESTIBA SMPN 3 Batu')]
class EbookPage extends Component
{
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = '';

    public string $classFilter = '';

    public ?int $selectedEbookId = null;

    public bool $showPreview = false;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function selectEbook(int $id, bool $openPreview = false): void
    {
        $this->selectedEbookId = $id;
        $this->showPreview = $openPreview;
    }

    public function render()
    {
        $ebooks = Ebook::published()
            ->with(['coverFile', 'documentFile'])
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%")->orWhere('author', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->when($this->classFilter, fn ($q) => $q->where('target_class', $this->classFilter))
            ->orderByDesc('published_at')
            ->paginate(12);

        $categories = Ebook::published()->distinct()->pluck('category');
        $selectedEbook = $this->selectedEbookId
            ? Ebook::published()->with(['coverFile', 'documentFile'])->find($this->selectedEbookId)
            : null;

        return view('livewire.portal.ebook-page', [
            'ebooks' => $ebooks,
            'categories' => $categories,
            'selectedEbook' => $selectedEbook,
        ]);
    }
}
