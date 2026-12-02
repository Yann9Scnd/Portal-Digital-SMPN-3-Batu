<?php

use App\Http\Controllers\Admin\ReportExportController;
use App\Http\Controllers\Auth\InvitationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\MediaController;
use App\Livewire\Admin\AuditLogViewer;
use App\Livewire\Admin\BackupManager;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\EbookManager;
use App\Livewire\Admin\JadwalManager;
use App\Livewire\Admin\LabIpaManager;
use App\Livewire\Admin\ReportPage;
use App\Livewire\Admin\SarprasManager;
use App\Livewire\Admin\UserManager;
use App\Livewire\Portal\EbookPage;
use App\Livewire\Portal\Home;
use App\Livewire\Portal\JadwalPage;
use App\Livewire\Portal\LabIpaPage;
use App\Livewire\Portal\SarprasPage;
use Illuminate\Support\Facades\Route;

Route::domain(config('estiba.admin_domain'))->group(function () {
    Route::get('/', fn () => redirect()->route(auth()->check() ? 'admin.dashboard' : 'admin.login'));

    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [LoginController::class, 'login'])->name('admin.login.attempt');
        Route::get('/invite/{token}', [InvitationController::class, 'show'])->name('admin.invite.show');
        Route::post('/invite/{token}', [InvitationController::class, 'accept'])->name('admin.invite.accept');
    });

    Route::middleware(['auth', 'active.user'])->group(function () {
        Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', Dashboard::class)->name('admin.dashboard');
        Route::get('/management/jadwal', JadwalManager::class)->name('admin.jadwal');
        Route::get('/management/ebook', EbookManager::class)->name('admin.ebook');
        Route::get('/management/sarpras', SarprasManager::class)->name('admin.sarpras');
        Route::get('/management/labipa', LabIpaManager::class)->name('admin.labipa');
        Route::get('/management/laporan', ReportPage::class)->name('admin.laporan');
        Route::get('/management/laporan/export/{type}/{format}', [ReportExportController::class, 'export'])->name('admin.laporan.export');
        Route::get('/management/users', UserManager::class)->name('admin.users');
        Route::get('/management/audit', AuditLogViewer::class)->name('admin.audit');
        Route::get('/management/backups', BackupManager::class)->name('admin.backups');
        Route::get('/media/{mediaFile}', [MediaController::class, 'show'])->name('admin.media.show');
    });
});

Route::get('/', Home::class)->name('portal.home');
Route::get('/jadwal', JadwalPage::class)->name('portal.jadwal');
Route::get('/ebook', EbookPage::class)->name('portal.ebook');
Route::get('/sarpras', SarprasPage::class)->name('portal.sarpras');
Route::get('/labipa', LabIpaPage::class)->name('portal.labipa');
Route::get('/media/{mediaFile}', [MediaController::class, 'show'])->name('media.show');
