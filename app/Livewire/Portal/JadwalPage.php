<?php

namespace App\Livewire\Portal;

use App\Models\SchoolEvent;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Jadwal Sekolah — ESTIBA SMPN 3 Batu')]
class JadwalPage extends Component
{
    public string $viewMode = 'calendar';

    public string $search = '';

    public string $categoryFilter = '';

    public int $year;

    public int $month;

    public ?int $selectedDay = null;

    public ?int $selectedEventId = null;

    public function mount(): void
    {
        $now = now('Asia/Jakarta');
        $this->year = $now->year;
        $this->month = $now->month;
        $this->selectedDay = $now->day;
    }

    public function prevMonth(): void
    {
        $this->shiftMonth(-1);
    }

    public function nextMonth(): void
    {
        $this->shiftMonth(1);
    }

    public function selectDay(int $day): void
    {
        $this->selectedDay = $day;
    }

    public function selectEvent(int $id): void
    {
        $this->selectedEventId = $id;
    }

    private function shiftMonth(int $by): void
    {
        $d = Carbon::create($this->year, $this->month, 1, 0, 0, 0, 'Asia/Jakarta')->addMonths($by);
        $this->year = $d->year;
        $this->month = $d->month;
        $this->selectedDay = null;
    }

    public function render()
    {
        $current = Carbon::create($this->year, $this->month, 1, 0, 0, 0, 'Asia/Jakarta');
        $start = $current->copy()->startOfMonth();
        $end = $current->copy()->endOfMonth();

        $base = SchoolEvent::published()
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter));

        $events = (clone $base)
            ->when($this->viewMode === 'calendar', fn ($q) => $q->where('start_date', '<=', $end->toDateString())
                ->where(fn ($q) => $q->where('end_date', '>=', $start->toDateString())
                    ->orWhere(fn ($q) => $q->whereNull('end_date')->where('start_date', '>=', $start->toDateString()))))
            ->orderBy('start_date')->orderBy('start_time')
            ->get();

        $byDay = [];
        foreach ($events as $e) {
            $from = max($e->start_date->copy()->startOfDay(), $start);
            $to = min(($e->end_date ?? $e->start_date)->copy()->startOfDay(), $end);
            for ($d = $from->copy(); $d->lte($to); $d->addDay()) {
                $byDay[$d->day][] = $e;
            }
        }

        $categories = SchoolEvent::published()->distinct()->orderBy('category')->pluck('category');
        $palette = config('estiba.event_palette');
        $colors = [];
        foreach ($categories->values() as $i => $cat) {
            $colors[$cat] = $palette[$i % count($palette)];
        }

        return view('livewire.portal.jadwal-page', [
            'current' => $current,
            'events' => $events,
            'byDay' => $byDay,
            'categories' => $categories,
            'colors' => $colors,
            'selectedEvent' => $this->selectedEventId ? SchoolEvent::published()->with('attachment')->find($this->selectedEventId) : null,
        ]);
    }
}
