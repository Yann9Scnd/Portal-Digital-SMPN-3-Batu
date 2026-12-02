<?php

namespace App\Livewire\Portal;

use App\Models\LaboratoryItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.portal')]
#[Title('Laboratorium IPA — ESTIBA SMPN 3 Batu')]
class LabIpaPage extends Component
{
    use WithPagination;

    public string $search = '';

    public string $categoryFilter = '';

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = LaboratoryItem::published()
            ->select(['id', 'name', 'category', 'public_location', 'quantity', 'unit', 'condition', 'photo_file_id', 'description'])
            ->with('photoFile')
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->orderBy('name')
            ->paginate(12);

        $categories = LaboratoryItem::published()->distinct()->pluck('category');

        return view('livewire.portal.lab-ipa-page', [
            'items' => $items,
            'categories' => $categories,
        ]);
    }
}
