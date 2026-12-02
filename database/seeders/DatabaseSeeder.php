<?php

namespace Database\Seeders;

use App\Models\Ebook;
use App\Models\Facility;
use App\Models\LaboratoryItem;
use App\Models\SchoolEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RbacSeeder::class);

        $admin = User::where('email', 'admin@smpn3batu.sch.id')->first();
        if (! $admin) {
            return;
        }

        $by = ['created_by' => $admin->id, 'published_by' => $admin->id, 'status' => 'published', 'published_at' => now()];

        if (SchoolEvent::count() === 0) {
            foreach ([
                ['Asesmen Sumatif Tengah Semester (ASTS) Genap', 'Akademik', 5, 10, '07:30', '12:00', 'Ruang Kelas VII - IX', 'Pelaksanaan ujian berbasis komputer (CBT) pukul 07.30 WIB.'],
                ['Upacara Bendera Hari Senin', 'Kegiatan', 0, null, '07:00', '08:00', 'Lapangan Utama SMPN 3 Batu', 'Upacara bendera rutin dan pengarahan kepala sekolah.'],
                ['Pentas Seni ESTIBA JUARA', 'Kesiswaan', 14, null, '09:00', '13:00', 'Aula SMPN 3 Batu', 'Pentas seni dan pameran karya siswa dalam rangka ESTIBA JUARA.'],
                ['Kegiatan UM Mengajar', 'Kemitraan', 3, 20, '08:00', '14:00', 'SMPN 3 Batu', 'Pendampingan belajar oleh mahasiswa Universitas Negeri Malang.'],
            ] as [$t, $cat, $start, $end, $st, $en, $loc, $desc]) {
                SchoolEvent::create($by + [
                    'title' => $t, 'category' => $cat,
                    'start_date' => now()->addDays($start)->toDateString(),
                    'end_date' => $end ? now()->addDays($end)->toDateString() : null,
                    'start_time' => $st, 'end_time' => $en, 'location' => $loc, 'description' => $desc,
                ]);
            }
        }

        if (Ebook::count() === 0) {
            foreach ([
                ['Ilmu Pengetahuan Alam (IPA) Kelas VII', 'Tim Kemdikbudristek', 'IPA', 'VII', 264, 'Buku teks utama siswa Kurikulum Merdeka.'],
                ['Matematika Kelas VIII', 'Tim Kemdikbudristek', 'Matematika', 'VIII', 312, 'Buku teks Matematika Kurikulum Merdeka untuk kelas VIII.'],
                ['Bahasa Indonesia Kelas IX', 'Tim Kemdikbudristek', 'Bahasa', 'IX', 280, 'Buku teks Bahasa Indonesia Kurikulum Merdeka untuk kelas IX.'],
                ['Panduan Literasi Sekolah', 'Perpustakaan SMPN 3 Batu', 'Umum', 'Umum', 96, 'Panduan gerakan literasi dan tata tertib perpustakaan.'],
            ] as [$t, $a, $cat, $cls, $pg, $desc]) {
                Ebook::create($by + [
                    'title' => $t, 'author' => $a, 'category' => $cat, 'target_class' => $cls,
                    'page_count' => $pg, 'description' => $desc, 'access_mode' => 'preview_and_download',
                ]);
            }
        }

        if (Facility::count() === 0) {
            foreach ([
                ['SRP-001', 'Ruang Kelas Multimedia (24 Rombel)', 'Ruang & Gedung', 'Gedung Kelas', 24, 'Ruang', 'Dilengkapi proyektor LCD dan Wi-Fi sekolah.'],
                ['SRP-002', 'Perpustakaan Sekolah', 'Ruang & Gedung', 'Gedung Utama', 1, 'Ruang', 'Ruang baca dan koleksi buku fisik serta E-Book.'],
                ['SRP-003', 'Lapangan Upacara & Olahraga', 'Olahraga', 'Halaman Sekolah', 1, 'Unit', 'Lapangan serbaguna untuk upacara dan kegiatan olahraga.'],
            ] as [$code, $n, $cat, $loc, $qty, $unit, $desc]) {
                Facility::create($by + [
                    'inventory_code' => $code, 'name' => $n, 'category' => $cat, 'public_location' => $loc,
                    'quantity' => $qty, 'unit' => $unit, 'condition' => 'baik', 'description' => $desc,
                ]);
            }
        }

        if (LaboratoryItem::count() === 0) {
            foreach ([
                ['LAB-001', 'Mikroskop Binokuler Siswa', 'Alat Optik', 18, 'Unit', 'Perbesaran hingga 1000x dengan iluminator LED.'],
                ['LAB-002', 'Tabung Reaksi & Rak', 'Alat Gelas', 60, 'Buah', 'Tabung reaksi borosilikat untuk praktikum kimia dasar.'],
                ['LAB-003', 'Neraca Digital', 'Alat Ukur', 6, 'Unit', 'Neraca digital ketelitian 0,01 gram.'],
            ] as [$code, $n, $cat, $qty, $unit, $desc]) {
                LaboratoryItem::create($by + [
                    'inventory_code' => $code, 'name' => $n, 'category' => $cat, 'quantity' => $qty, 'unit' => $unit,
                    'condition' => 'baik', 'public_location' => 'Laboratorium IPA', 'description' => $desc,
                ]);
            }
        }
    }
}
