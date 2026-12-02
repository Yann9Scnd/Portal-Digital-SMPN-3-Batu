<?php

namespace App\Livewire\Portal;

use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\SchoolEvent;
use App\Support\PortalStats;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Portal Resmi SMPN 3 Batu — ESTIBA')]
class Home extends Component
{
    public string $search = '';

    public function render()
    {
        $like = fn ($col) => fn ($q) => $q->when($this->search, fn ($q) => $q->where($col, 'like', "%{$this->search}%"));

        $latest = collect();

        if ($e = SchoolEvent::published()->tap($like('title'))->orderByDesc('published_at')->first()) {
            $latest->push(['cat' => 'jadwal', 'title' => $e->title, 'detail' => $e->description ?? '', 'meta' => $e->start_date->translatedFormat('d M Y'), 'image' => null]);
        }
        if ($b = Ebook::published()->tap($like('title'))->orderByDesc('published_at')->first()) {
            $latest->push(['cat' => 'ebook', 'title' => $b->title, 'detail' => $b->description ?? '', 'meta' => $b->page_count ? $b->page_count.' Halaman' : $b->author, 'image' => $b->cover_file_id]);
        }
        if ($f = Facility::published()->tap($like('name'))->orderByDesc('published_at')->first()) {
            $latest->push(['cat' => 'sarpras', 'title' => $f->name, 'detail' => $f->description ?? '', 'meta' => $f->quantity.' '.$f->unit, 'image' => $f->photo_file_id]);
        }
        if ($l = LaboratoryItem::published()->tap($like('name'))->orderByDesc('published_at')->first()) {
            $latest->push(['cat' => 'labipa', 'title' => $l->name, 'detail' => $l->description ?? '', 'meta' => $l->quantity.' '.$l->unit, 'image' => $l->photo_file_id]);
        }

        $slides = collect(glob(public_path('images/hero/*.{jpg,jpeg,png,webp}'), GLOB_BRACE))
            ->sort()->map(fn ($p) => 'images/hero/'.basename($p))->values()->all();

        return view('livewire.portal.home', [
            'slides' => $slides,
            'stats' => PortalStats::counts(),
            'latest' => $latest->all(),
        ]);
    }
}
