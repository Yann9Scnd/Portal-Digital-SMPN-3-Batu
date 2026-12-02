<?php

namespace App\Console\Commands;

use App\Models\BackupLog;
use App\Services\BackupService;
use Illuminate\Console\Command;

class EstibaRestoreCommand extends Command
{
    protected $signature = 'estiba:restore {backup_id : ID catatan backup pada backup_logs}';

    protected $description = 'Memulihkan database dan file ESTIBA dari catatan backup tertentu';

    public function handle(BackupService $service): int
    {
        $backup = BackupLog::findOrFail($this->argument('backup_id'));

        if (! $this->confirm("Pulihkan data dari backup #{$backup->id} ({$backup->path})? Data saat ini akan ditimpa.")) {
            return self::SUCCESS;
        }

        $service->restore($backup);
        $this->info('Restore berhasil dijalankan.');

        return self::SUCCESS;
    }
}
