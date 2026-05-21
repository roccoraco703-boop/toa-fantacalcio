<?php

namespace App\Services;

class BackupService
{
    protected $backupPath;
    protected $logModel;

    public function __construct()
    {
        $this->backupPath = WRITEPATH . 'backups/';
        $this->logModel   = new \App\Models\BackupLogModel();
        if (! is_dir($this->backupPath)) {
            mkdir($this->backupPath, 0755, true);
        }
    }

    public function backupDatabase(): array
    {
        $logId = $this->logModel->insert([
            'type'       => 'database',
            'path'       => '',
            'status'     => 'running',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        try {
            $dbConfig = \Config\Database::connect()->getConfig();
            $dbName   = $dbConfig['database'];
            $filename = "db_{$dbName}_" . date('Y-m-d_His') . '.sql';
            $filepath = $this->backupPath . $filename;

            $host = $dbConfig['hostname'];
            $user = $dbConfig['username'];
            $pass = $dbConfig['password'];

            $cmd = sprintf(
                'mysqldump --host=%s --user=%s --password=%s %s > %s',
                escapeshellarg($host),
                escapeshellarg($user),
                escapeshellarg($pass),
                escapeshellarg($dbName),
                escapeshellarg($filepath)
            );

            exec($cmd, $output, $return);

            if ($return !== 0) {
                throw new \Exception('mysqldump failed with code ' . $return);
            }

            $size = filesize($filepath);
            $this->logModel->update($logId, [
                'path'        => $filepath,
                'status'      => 'success',
                'size'        => $size,
                'finished_at' => date('Y-m-d H:i:s'),
            ]);

            return ['success' => true, 'file' => $filepath, 'size' => $size];
        } catch (\Throwable $e) {
            $this->logModel->update($logId, [
                'status'      => 'failed',
                'message'     => $e->getMessage(),
                'finished_at' => date('Y-m-d H:i:s'),
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function backupUploads(): array
    {
        $logId = $this->logModel->insert([
            'type'       => 'uploads',
            'path'       => '',
            'status'     => 'running',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        try {
            $source = WRITEPATH . 'uploads/';
            $filename = "uploads_" . date('Y-m-d_His') . '.zip';
            $filepath = $this->backupPath . $filename;

            if (! is_dir($source)) {
                throw new \Exception('Uploads directory not found');
            }

            $zip = new \ZipArchive();
            if ($zip->open($filepath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new \Exception('Cannot create zip archive');
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($source),
                \RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $file) {
                if ($file->isFile()) {
                    $relative = str_replace($source, '', $file->getPathname());
                    $zip->addFile($file->getPathname(), $relative);
                }
            }
            $zip->close();

            $size = filesize($filepath);
            $this->logModel->update($logId, [
                'path'        => $filepath,
                'status'      => 'success',
                'size'        => $size,
                'finished_at' => date('Y-m-d H:i:s'),
            ]);

            return ['success' => true, 'file' => $filepath, 'size' => $size];
        } catch (\Throwable $e) {
            $this->logModel->update($logId, [
                'status'      => 'failed',
                'message'     => $e->getMessage(),
                'finished_at' => date('Y-m-d H:i:s'),
            ]);
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function cleanup(int $keepDays = 7): void
    {
        $files = glob($this->backupPath . '*');
        $now   = time();
        foreach ($files as $file) {
            if (is_file($file) && ($now - filemtime($file)) > ($keepDays * 86400)) {
                unlink($file);
            }
        }
    }
}
