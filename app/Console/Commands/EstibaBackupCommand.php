<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class EstibaBackupCommand extends Command
{
    protected $signature = 'estiba:backup {type=daily : Jenis backup (daily|monthly|manual)}';

    protected $description = 'Menjalankan backup database dan file ESTIBA ke remote storage';

    public function handle(BackupService $service): int
    {
        $type = $this->argument('type');
        $log = $service->runBackup($type);

        if ($log->status === 'success') {
            $this->info("Backup {$type} berhasil: {$log->path}");

            return self::SUCCESS;
        }

        $this->error("Backup {$type} gagal: {$log->message}");

        return self::FAILURE;
    }
}
