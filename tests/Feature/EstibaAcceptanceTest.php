<?php

namespace Tests\Feature;

use App\Livewire\Admin\JadwalManager;
use App\Models\Ebook;
use App\Models\Facility;
use App\Models\Invitation;
use App\Models\LaboratoryItem;
use App\Models\MediaFile;
use App\Models\Permission;
use App\Models\Role;
use App\Models\SchoolEvent;
use App\Models\User;
use App\Models\UserPermission;
use App\Services\BackupService;
use Database\Seeders\RbacSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class EstibaAcceptanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RbacSeeder::class);
    }

    public function test_portal_pages_are_accessible_without_login_and_do_not_expose_backend(): void
    {
        $portalBase = 'http://'.config('estiba.portal_domain');

        $this->get($portalBase.'/')->assertOk()->assertSee('ESTIBA');
        $this->get($portalBase.'/jadwal')->assertOk();
        $this->get($portalBase.'/ebook')->assertOk();
        $this->get($portalBase.'/sarpras')->assertOk();
        $this->get($portalBase.'/labipa')->assertOk();

        $this->get($portalBase.'/login')->assertNotFound();
        $this->get($portalBase.'/dashboard')->assertNotFound();
    }

    public function test_backend_login_and_inactive_user_blocking(): void
    {
        $adminBase = 'http://'.config('estiba.admin_domain');

        $this->get($adminBase.'/dashboard')->assertRedirect($adminBase.'/login');

        $guru = User::factory()->create(['is_active' => false, 'password' => 'Secret123!']);
        $guru->roles()->sync([Role::where('name', 'guru')->first()->id]);

        $this->post($adminBase.'/login', [
            'login' => $guru->email,
            'password' => 'Secret123!',
        ])->assertSessionHasErrors('login');

        $this->post($adminBase.'/login', [
            'login' => 'admin@smpn3batu.sch.id',
            'password' => config('estiba.admin_password'),
        ])->assertRedirect($adminBase.'/dashboard');

        $this->assertDatabaseHas('activity_logs', [
            'action' => 'login',
            'module' => 'auth',
        ]);
    }

    public function test_guru_invitation_activation_and_single_use_token(): void
    {
        $adminBase = 'http://'.config('estiba.admin_domain');

        $guru = User::factory()->create([
            'is_active' => false,
            'activated_at' => null,
        ]);
        $guru->roles()->sync([Role::where('name', 'guru')->first()->id]);

        $invite = Invitation::createForUser($guru);

        $this->get($adminBase.'/invite/'.$invite['token'])->assertOk();

        $this->post($adminBase.'/invite/'.$invite['token'], [
            'password' => 'GuruBaru123!',
            'password_confirmation' => 'GuruBaru123!',
        ])->assertRedirect($adminBase.'/login');

        $guru->refresh();
        $this->assertTrue($guru->is_active);
        $this->assertNotNull($guru->activated_at);

        $this->get($adminBase.'/invite/'.$invite['token'])
            ->assertSee('tidak valid atau sudah kedaluwarsa');
    }

    public function test_published_edit_creates_draft_revision_and_keeps_public_version(): void
    {
        $admin = User::where('email', 'admin@smpn3batu.sch.id')->first();

        $event = SchoolEvent::create([
            'title' => 'Judul Publik Awal',
            'category' => 'Akademik',
            'start_date' => now()->toDateString(),
            'status' => 'published',
            'published_at' => now(),
            'created_by' => $admin->id,
            'published_by' => $admin->id,
        ]);

        $this->actingAs($admin);

        Livewire::test(JadwalManager::class)
            ->call('edit', $event->id)
            ->set('title', 'Judul Revisi Baru')
            ->call('save');

        $event->refresh();
        $this->assertEquals('Judul Publik Awal', $event->title);
        $this->assertNotNull($event->latestDraftRevision());

        $portalBase = 'http://'.config('estiba.portal_domain');
        $this->get($portalBase.'/jadwal')->assertSee('Judul Publik Awal')->assertDontSee('Judul Revisi Baru');

        Livewire::test(JadwalManager::class)->call('publish', $event->id);
        $event->refresh();
        $this->assertEquals('Judul Revisi Baru', $event->title);
    }

    public function test_soft_delete_and_admin_restore_preserves_status(): void
    {
        $admin = User::where('email', 'admin@smpn3batu.sch.id')->first();
        $event = SchoolEvent::create([
            'title' => 'Agenda Uji Hapus',
            'category' => 'Akademik',
            'start_date' => now()->toDateString(),
            'status' => 'published',
            'published_at' => now(),
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin);
        Livewire::test(JadwalManager::class)->call('delete', $event->id);
        $this->assertSoftDeleted('school_events', ['id' => $event->id]);

        Livewire::test(JadwalManager::class)->call('restore', $event->id);
        $event->refresh();
        $this->assertNull($event->deleted_at);
        $this->assertEquals('published', $event->status);
    }

    public function test_internal_fields_are_not_exposed_on_public_sarpras_and_labipa(): void
    {
        Facility::create([
            'inventory_code' => 'SECRET-SRP-999',
            'name' => 'Meja Belajar',
            'category' => 'Mebel',
            'public_location' => 'Gedung B',
            'specific_location' => 'Gudang Rahasia Lantai 3',
            'quantity' => 5,
            'unit' => 'Unit',
            'condition' => 'baik',
            'internal_notes' => 'Catatan Internal Rahasia',
            'status' => 'published',
            'published_at' => now(),
        ]);

        LaboratoryItem::create([
            'inventory_code' => 'SECRET-LAB-888',
            'name' => 'Tabung Reaksi',
            'category' => 'Gelas Kimia',
            'quantity' => 20,
            'unit' => 'Buah',
            'condition' => 'baik',
            'public_location' => 'Lab IPA',
            'storage_location' => 'Brankas Kimia B1',
            'maintenance_notes' => 'Catatan Pemeliharaan Internal',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $portalBase = 'http://'.config('estiba.portal_domain');

        $this->get($portalBase.'/sarpras')
            ->assertOk()
            ->assertSee('Meja Belajar')
            ->assertSee('Gedung B')
            ->assertDontSee('SECRET-SRP-999')
            ->assertDontSee('Gudang Rahasia Lantai 3')
            ->assertDontSee('Catatan Internal Rahasia');

        $this->get($portalBase.'/labipa')
            ->assertOk()
            ->assertSee('Tabung Reaksi')
            ->assertDontSee('SECRET-LAB-888')
            ->assertDontSee('Brankas Kimia B1')
            ->assertDontSee('Catatan Pemeliharaan Internal');
    }

    public function test_ebook_access_mode_enforced_at_media_endpoint(): void
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->create('buku.pdf', 100, 'application/pdf');
        $path = $file->store('estiba/ebook_file/test', 'local');

        $media = MediaFile::create([
            'disk' => 'local',
            'path' => $path,
            'original_name' => 'buku.pdf',
            'mime_type' => 'application/pdf',
            'size_bytes' => 1024,
            'purpose' => 'ebook_file',
        ]);

        $ebook = Ebook::create([
            'title' => 'Buku Preview Saja',
            'author' => 'Penulis',
            'category' => 'Umum',
            'document_file_id' => $media->id,
            'access_mode' => 'preview_only',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $portalBase = 'http://'.config('estiba.portal_domain');
        $this->get($portalBase.'/media/'.$media->id)->assertOk();
        $this->get($portalBase.'/media/'.$media->id.'?download=1')->assertForbidden();

        $ebook->update(['access_mode' => 'download_only']);
        $this->get($portalBase.'/media/'.$media->id)->assertForbidden();
        $this->get($portalBase.'/media/'.$media->id.'?download=1')->assertOk();
    }

    public function test_permission_enforcement_for_guru_and_report_export(): void
    {
        $guru = User::factory()->create(['is_active' => true]);
        $guru->roles()->sync([Role::where('name', 'guru')->first()->id]);

        $adminBase = 'http://'.config('estiba.admin_domain');
        $this->actingAs($guru);

        $this->get($adminBase.'/management/laporan/export/jadwal/xlsx')->assertForbidden();

        $exportPerm = Permission::where('name', 'laporan.export')->first();
        UserPermission::create(['user_id' => $guru->id, 'permission_id' => $exportPerm->id, 'allowed' => true]);

        $this->get($adminBase.'/management/laporan/export/jadwal/xlsx')->assertOk();
        $this->get($adminBase.'/management/laporan/export/jadwal/pdf')->assertOk();
    }

    public function test_s3_backup_and_restore_roundtrip(): void
    {
        Storage::fake('s3');
        Storage::fake('local');
        config(['estiba.backup_disk' => 's3']);

        $admin = User::where('email', 'admin@smpn3batu.sch.id')->first();
        SchoolEvent::create([
            'title' => 'Jadwal Sebelum Backup',
            'category' => 'Akademik',
            'start_date' => now()->toDateString(),
            'status' => 'published',
            'published_at' => now(),
            'created_by' => $admin->id,
        ]);

        $service = app(BackupService::class);
        $log = $service->runBackup('daily', $admin->id);

        $this->assertEquals('success', $log->status);
        $this->assertTrue(Storage::disk('s3')->exists($log->path));
        $this->assertEquals(14, (int) round(now()->diffInDays($log->expires_at)));

        SchoolEvent::where('title', 'Jadwal Sebelum Backup')->forceDelete();
        $this->assertDatabaseMissing('school_events', ['title' => 'Jadwal Sebelum Backup']);

        $service->restore($log, $admin->id);
        $this->assertDatabaseHas('school_events', ['title' => 'Jadwal Sebelum Backup']);
    }
}
