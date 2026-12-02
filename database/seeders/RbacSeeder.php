<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            'jadwal' => 'Jadwal Sekolah',
            'ebook' => 'E-Book Perpustakaan',
            'sarpras' => 'Sarana Prasarana',
            'labipa' => 'Laboratorium IPA',
            'laporan' => 'Laporan & Ekspor',
            'pengguna' => 'Manajemen Pengguna',
            'pengaturan' => 'Pengaturan Sistem',
        ];

        $actions = [
            'view' => 'Lihat',
            'create' => 'Tambah',
            'update' => 'Ubah',
            'delete' => 'Hapus',
            'publish' => 'Publikasi',
            'archive' => 'Arsip',
            'export' => 'Ekspor',
        ];

        $allPermissionIds = [];
        $guruDefaultIds = [];

        foreach ($modules as $modKey => $modLabel) {
            foreach ($actions as $actKey => $actLabel) {
                $perm = Permission::firstOrCreate(
                    ['name' => "{$modKey}.{$actKey}"],
                    [
                        'module' => $modKey,
                        'action' => $actKey,
                        'label' => "{$actLabel} {$modLabel}",
                    ]
                );
                $allPermissionIds[] = $perm->id;

                if (in_array($modKey, ['jadwal', 'ebook', 'sarpras', 'labipa'], true)
                    && in_array($actKey, ['view', 'create', 'update'], true)) {
                    $guruDefaultIds[] = $perm->id;
                }
            }
        }

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin'],
            ['label' => 'Administrator', 'description' => 'Akses penuh seluruh sistem ESTIBA']
        );
        $adminRole->permissions()->sync($allPermissionIds);

        $guruRole = Role::firstOrCreate(
            ['name' => 'guru'],
            ['label' => 'Guru', 'description' => 'Pengelola konten sesuai hak akses']
        );
        $guruRole->permissions()->sync($guruDefaultIds);

        $admin = User::firstOrCreate(
            ['email' => 'admin@smpn3batu.sch.id'],
            [
                'name' => 'Administrator ESTIBA',
                'username' => 'admin',
                'password' => config('estiba.admin_password') ?: Str::password(32),
                'is_active' => true,
                'activated_at' => now(),
                'email_verified_at' => now(),
            ]
        );
        $admin->roles()->syncWithoutDetaching([$adminRole->id]);

        $settings = [
            'school_name' => 'SMPN 3 Batu',
            'portal_name' => 'ESTIBA — Portal Digital Informasi & Sarana',
            'school_address' => 'Jl. Raya Beji No. 1, Kec. Junrejo, Kota Batu, Jawa Timur',
            'school_phone' => '(0341) 591234',
            'school_email' => 'info@smpn3batu.sch.id',
        ];

        foreach ($settings as $key => $val) {
            SchoolSetting::firstOrCreate(['key' => $key], ['value' => $val]);
        }
    }
}
