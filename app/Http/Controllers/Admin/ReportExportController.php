<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\SchoolEvent;
use Dompdf\Dompdf;
use Illuminate\Http\Response;
use Shuchkin\SimpleXLSXGen;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportExportController extends Controller
{
    public function export(string $type, string $format): Response|StreamedResponse
    {
        abort_unless(auth()->user()->canModule('laporan', 'export'), 403);
        abort_unless(in_array($format, ['xlsx', 'pdf'], true), 404);

        [$title, $headers, $rows] = $this->buildDataset($type);

        ActivityLog::record('export', 'laporan', "Ekspor laporan {$type} ({$format})");

        if ($format === 'xlsx') {
            $data = array_merge([$headers], $rows);
            $xlsx = SimpleXLSXGen::fromArray($data);
            $filename = "estiba-{$type}-".now()->format('Ymd-His').'.xlsx';

            return response($xlsx->__toString(), 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        $html = view('admin.reports.pdf', [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generatedAt' => now()->format('d M Y H:i').' WIB',
        ])->render();

        $dompdf = new Dompdf;
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = "estiba-{$type}-".now()->format('Ymd-His').'.pdf';

        return response($dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    private function buildDataset(string $type): array
    {
        return match ($type) {
            'jadwal' => [
                'Rekap Jadwal Sekolah',
                ['Judul', 'Kategori', 'Mulai', 'Selesai', 'Lokasi', 'Status'],
                SchoolEvent::orderByDesc('start_date')->get()->map(fn ($e) => [
                    $e->title,
                    $e->category,
                    $e->start_date->format('Y-m-d'),
                    $e->end_date?->format('Y-m-d') ?? '-',
                    $e->location ?? '-',
                    $e->status,
                ])->all(),
            ],
            'ebook' => [
                'Rekap E-Book Perpustakaan',
                ['Judul', 'Penulis', 'Kategori', 'Kelas', 'Mode Akses', 'Status'],
                Ebook::latest()->get()->map(fn ($b) => [
                    $b->title,
                    $b->author,
                    $b->category,
                    $b->target_class ?? 'Umum',
                    $b->access_mode,
                    $b->status,
                ])->all(),
            ],
            'sarpras' => [
                'Rekap Sarana Prasarana',
                ['Kode', 'Nama', 'Kategori', 'Jumlah', 'Satuan', 'Kondisi', 'Lokasi Spesifik', 'Status'],
                Facility::latest()->get()->map(fn ($f) => [
                    $f->inventory_code,
                    $f->name,
                    $f->category,
                    $f->quantity,
                    $f->unit,
                    $f->condition,
                    $f->specific_location ?? $f->public_location ?? '-',
                    $f->status,
                ])->all(),
            ],
            'labipa' => [
                'Rekap Inventaris Lab IPA',
                ['Kode', 'Nama Alat', 'Kategori', 'Jumlah', 'Satuan', 'Kondisi', 'Penyimpanan', 'Status'],
                LaboratoryItem::latest()->get()->map(fn ($l) => [
                    $l->inventory_code,
                    $l->name,
                    $l->category,
                    $l->quantity,
                    $l->unit,
                    $l->condition,
                    $l->storage_location ?? $l->public_location ?? '-',
                    $l->status,
                ])->all(),
            ],
            'kondisi' => [
                'Rekap Kondisi Inventaris',
                ['Modul', 'Baik', 'Rusak Ringan', 'Rusak Berat', 'Total Item'],
                [
                    [
                        'Sarana Prasarana',
                        Facility::where('condition', 'baik')->count(),
                        Facility::where('condition', 'rusak_ringan')->count(),
                        Facility::where('condition', 'rusak_berat')->count(),
                        Facility::count(),
                    ],
                    [
                        'Laboratorium IPA',
                        LaboratoryItem::where('condition', 'baik')->count(),
                        LaboratoryItem::where('condition', 'rusak_ringan')->count(),
                        LaboratoryItem::where('condition', 'rusak_berat')->count(),
                        LaboratoryItem::count(),
                    ],
                ],
            ],
            'aktivitas' => [
                'Rekap Aktivitas Pengguna',
                ['Waktu', 'Pengguna', 'Modul', 'Aksi', 'Ringkasan'],
                ActivityLog::with('user')->latest('created_at')->limit(500)->get()->map(fn ($a) => [
                    $a->created_at->format('Y-m-d H:i:s'),
                    $a->user?->name ?? 'Sistem',
                    $a->module,
                    $a->action,
                    $a->summary ?? '-',
                ])->all(),
            ],
            default => abort(404),
        };
    }
}
