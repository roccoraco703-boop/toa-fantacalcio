<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class BackupCommand extends BaseCommand
{
    protected $group       = 'Maintenance';
    protected $name        = 'backup:run';
    protected $description = 'Run database and uploads backup';

    public function run(array $params)
    {
        $type = $params[0] ?? 'all';
        $svc  = new \App\Services\BackupService();

        if ($type === 'all' || $type === 'database') {
            CLI::write('Running database backup...', 'yellow');
            $result = $svc->backupDatabase();
            if ($result['success']) {
                CLI::write('Database backup saved to: ' . $result['file'], 'green');
            } else {
                CLI::error('Database backup failed: ' . $result['error']);
            }
        }

        if ($type === 'all' || $type === 'uploads') {
            CLI::write('Running uploads backup...', 'yellow');
            $result = $svc->backupUploads();
            if ($result['success']) {
                CLI::write('Uploads backup saved to: ' . $result['file'], 'green');
            } else {
                CLI::error('Uploads backup failed: ' . $result['error']);
            }
        }

        if ($type === 'cleanup') {
            CLI::write('Cleaning old backups...', 'yellow');
            $svc->cleanup();
            CLI::write('Cleanup complete.', 'green');
        }
    }
}
