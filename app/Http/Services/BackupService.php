<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use ZipArchive;

class BackupService
{
    /**
     * Buat backup database
     */
    public function createBackup(): string
    {
        $backupName = 'backup-' . Carbon::now()->format('Y-m-d-H-i-s') . '.sql';
        $backupPath = storage_path('app/backups/' . $backupName);
        
        // Ensure directory exists
        if (!is_dir(dirname($backupPath))) {
            mkdir(dirname($backupPath), 0755, true);
        }

        // Get database configuration
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        // Create backup using mysqldump
        $command = "mysqldump --user={$username} --password={$password} --host={$host} {$database} > {$backupPath}";
        exec($command, $output, $returnVar);

        if ($returnVar !== 0) {
            throw new \Exception('Backup creation failed');
        }

        // Compress backup
        $compressedPath = $this->compressBackup($backupPath);

        // Delete original SQL file
        unlink($backupPath);

        // Save backup record to database
        $this->saveBackupRecord($compressedPath);

        return $compressedPath;
    }

    /**
     * Compress backup file
     */
    private function compressBackup(string $backupPath): string
    {
        $zipPath = str_replace('.sql', '.zip', $backupPath);
        
        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            $zip->addFile($backupPath, basename($backupPath));
            $zip->close();
        }

        return $zipPath;
    }

    /**
     * Save backup record to database
     */
    private function saveBackupRecord(string $backupPath): void
    {
        DB::table('backups')->insert([
            'filename' => basename($backupPath),
            'path' => $backupPath,
            'size' => filesize($backupPath),
            'created_by' => auth()->id(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Restore database from backup
     */
    public function restoreBackup(string $backupPath): bool
    {
        // Extract if compressed
        if (pathinfo($backupPath, PATHINFO_EXTENSION) === 'zip') {
            $backupPath = $this->extractBackup($backupPath);
        }

        // Get database configuration
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');
        $host = config('database.connections.mysql.host');

        // Restore database
        $command = "mysql --user={$username} --password={$password} --host={$host} {$database} < {$backupPath}";
        exec($command, $output, $returnVar);

        // Clean up extracted file if it was from zip
        if (pathinfo($backupPath, PATHINFO_EXTENSION) === 'sql' && strpos($backupPath, 'temp_') === 0) {
            unlink($backupPath);
        }

        return $returnVar === 0;
    }

    /**
     * Extract backup file
     */
    private function extractBackup(string $zipPath): string
    {
        $tempDir = storage_path('app/temp/');
        if (!is_dir($tempDir)) {
            mkdir($tempDir, 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath) === TRUE) {
            $zip->extractTo($tempDir);
            $zip->close();
        }

        // Get the first SQL file from the zip
        $files = scandir($tempDir);
        foreach ($files as $file) {
            if (pathinfo($file, PATHINFO_EXTENSION) === 'sql') {
                return $tempDir . $file;
            }
        }

        throw new \Exception('No SQL file found in backup');
    }

    /**
     * Get list of backups
     */
    public function getBackups(int $perPage = 15)
    {
        return DB::table('backups')
            ->leftJoin('users', 'backups.created_by', '=', 'users.id')
            ->select('backups.*', 'users.name as created_by_name')
            ->orderBy('backups.created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Delete backup
     */
    public function deleteBackup(int $backupId): bool
    {
        $backup = DB::table('backups')->where('id', $backupId)->first();
        
        if ($backup && file_exists($backup->path)) {
            unlink($backup->path);
        }

        return DB::table('backups')->where('id', $backupId)->delete() > 0;
    }

    /**
     * Clean up old backups
     */
    public function cleanupOldBackups(int $keepLast = 30): int
    {
        $backups = DB::table('backups')
            ->orderBy('created_at', 'desc')
            ->get();

        $deletedCount = 0;
        foreach ($backups->slice($keepLast) as $backup) {
            if (file_exists($backup->path)) {
                unlink($backup->path);
            }
            DB::table('backups')->where('id', $backup->id)->delete();
            $deletedCount++;
        }

        return $deletedCount;
    }

    /**
     * Get backup statistics
     */
    public function getBackupStats(): array
    {
        $totalBackups = DB::table('backups')->count();
        $totalSize = DB::table('backups')->sum('size');
        $lastBackup = DB::table('backups')->latest('created_at')->first();

        return [
            'total_backups' => $totalBackups,
            'total_size' => $totalSize,
            'last_backup' => $lastBackup ? Carbon::parse($lastBackup->created_at)->diffForHumans() : 'Never',
            'average_size' => $totalBackups > 0 ? $totalSize / $totalBackups : 0
        ];
    }

    /**
     * Download backup
     */
    public function downloadBackup(int $backupId): ?string
    {
        $backup = DB::table('backups')->where('id', $backupId)->first();
        
        if ($backup && file_exists($backup->path)) {
            return $backup->path;
        }

        return null;
    }
}