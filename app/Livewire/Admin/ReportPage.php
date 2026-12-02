<?php

namespace App\Livewire\Admin;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.admin')]
#[Title('Laporan & Ekspor — ESTIBA Backend')]
class ReportPage extends Component
{
    public function mount(): void
    {
        abort_unless(auth()->user()->canModule('laporan', 'view'), 403);
    }

    public function render()
    {
        $reports = [
            ['key' => 'jadwal', 'title' => 'Rekap Jadwal Sekolah', 'desc' => 'Seluruh jadwal dan kegiatan sekolah'],
            ['key' => 'ebook', 'title' => 'Rekap E-Book Perpustakaan', 'desc' => 'Koleksi E-Book beserta mode akses'],
            ['key' => 'sarpras', 'title' => 'Rekap Sarana Prasarana', 'desc' => 'Data lengkap inventaris sarana prasarana'],
            ['key' => 'labipa', 'title' => 'Rekap Inventaris Lab IPA', 'desc' => 'Daftar alat dan kondisi Laboratorium IPA'],
            ['key' => 'kondisi', 'title' => 'Rekap Kondisi Inventaris', 'desc' => 'Ringkasan kondisi Baik, Rusak Ringan, Rusak Berat'],
            ['key' => 'aktivitas', 'title' => 'Rekap Aktivitas Pengguna', 'desc' => 'Riwayat aktivitas audit log terbaru'],
        ];

        return view('livewire.admin.report-page', [
            'reports' => $reports,
        ])->layoutData(['header' => 'Laporan & Ekspor']);
    }
}
