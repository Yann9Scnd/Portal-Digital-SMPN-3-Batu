<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\BackupLog;
use App\Models\MediaFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BackupService
{
    private const TABLES = [
        'roles',
        'permissions',
        'users',
        'role_user',
        'permission_role',
        'user_permissions',
        'invitations',
        'media_files',
        'school_events',
        'ebooks',
        'facilities',
        'laboratory_items',
        'content_revisions',
        'school_settings',
        'activity_logs',
    ];

    public function runBackup(string $type = 'manual', ?int $userId = null): BackupLog
    {
        $disk = config('estiba.backup_disk', 's3');
        $timestamp = now('Asia/Jakarta')->format('Y/m/Ymd-His');
        $path = "estiba-backups/{$type}/backup-{$timestamp}.json.gz";

        $expiresAt = match ($type) {
            'daily' => now()->addDays(14),
            'monthly' => now()->addMonths(3),
            default => null,
        };

        try {
            $tablesData = [];
            foreach (self::TABLES as $table) {
                if (Schema::hasTable($table)) {
                    $tablesData[$table] = DB::table($table)->get()->map(fn ($r) => (array) $r)->all();
                }
            }

            $filesData = [];
            foreach (MediaFile::withTrashed()->get() as $media) {
                if (Storage::disk($media->disk)->exists($media->path)) {
                    $filesData[] = [
                        'disk' => $media->disk,
                        'path' => $media->path,
                        'content_base64' => base64_encode(Storage::disk($media->disk)->get($media->path)),
                    ];
                }
            }

            $payload = json_encode([
                'version' => '1.0',
                'created_at' => now('Asia/Jakarta')->toIso8601String(),
                'type' => $type,
                'tables' => $tablesData,
                'files' => $filesData,
            ], JSON_THROW_ON_ERROR);

            $compressed = gzencode($payload, 6);

            Storage::disk($disk)->put($path, $compressed);

            $log = BackupLog::create([
                'type' => $type,
                'disk' => $disk,
                'path' => $path,
                'size_bytes' => strlen($compressed),
                'status' => 'success',
                'message' => 'Backup berhasil diunggah.',
                'triggered_by' => $userId,
                'expires_at' => $expiresAt,
            ]);

            $this->pruneExpired($disk);

            ActivityLog::record('backup', 'backup', "Backup {$type} berhasil ({$path})", $log, null, $userId);

            return $log;
        } catch (Throwable $e) {
            $log = BackupLog::create([
                'type' => $type,
                'disk' => $disk,
                'path' => $path,
                'size_bytes' => 0,
                'status' => 'failed',
                'message' => $e->getMessage(),
                'triggered_by' => $userId,
                'expires_at' => $expiresAt,
            ]);

            ActivityLog::record('backup_failed', 'backup', "Backup {$type} gagal: {$e->getMessage()}", $log, null, $userId);

            return $log;
        }
    }

    public function restore(BackupLog $backupLog, ?int $userId = null): void
    {
        if ($backupLog->status !== 'success' || ! $backupLog->path) {
            throw new \RuntimeException('Backup tidak valid untuk dipulihkan.');
        }

        $storage = Storage::disk($backupLog->disk);
        if (! $storage->exists($backupLog->path)) {
            throw new \RuntimeException('File backup tidak ditemukan di storage.');
        }

        $raw = gzdecode($storage->get($backupLog->path));
        $data = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data) {
            Schema::disableForeignKeyConstraints();
            foreach (array_reverse(self::TABLES) as $table) {
                if (isset($data['tables'][$table]) && Schema::hasTable($table)) {
                    DB::table($table)->delete();
                }
            }
            foreach (self::TABLES as $table) {
                if (! empty($data['tables'][$table]) && Schema::hasTable($table)) {
                    foreach (array_chunk($data['tables'][$table], 200) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
            }
            Schema::enableForeignKeyConstraints();
        });

        foreach ($data['files'] ?? [] as $file) {
            Storage::disk($file['disk'])->put($file['path'], base64_decode($file['content_base64']));
        }

        ActivityLog::record('restore', 'backup', "Restore dari backup #{$backupLog->id} ({$backupLog->path})", $backupLog, null, $userId);
    }

    private function pruneExpired(string $disk): void
    {
        $expired = BackupLog::where('status', 'success')
            ->where('disk', $disk)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($expired as $item) {
            if ($item->path && Storage::disk($disk)->exists($item->path)) {
                Storage::disk($disk)->delete($item->path);
            }
            $item->delete();
        }
    }
}
