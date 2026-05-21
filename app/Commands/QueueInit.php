<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class QueueInit extends BaseCommand
{
    protected $group       = 'Queue';
    protected $name        = 'queue:init-tables';
    protected $description = 'Crea le tabelle del queue se mancanti';

    public function run(array $params)
    {
        $db = Database::connect();
        $tables = $db->listTables();

        if (! in_array('queue_jobs', $tables)) {
            $db->query("CREATE TABLE IF NOT EXISTS `queue_jobs` (
                `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                `queue` varchar(64) NOT NULL,
                `payload` text NOT NULL,
                `priority` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
                `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
                `attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
                `available_at` int(10) UNSIGNED NOT NULL,
                `created_at` int(10) UNSIGNED NOT NULL,
                PRIMARY KEY (`id`),
                KEY `queue_status_available_at` (`queue`, `status`, `available_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
            CLI::write('Tabella queue_jobs creata', 'green');
        } else {
            CLI::write('Tabella queue_jobs gia esistente', 'yellow');
        }

        if (! in_array('queue_jobs_failed', $tables)) {
            $db->query("CREATE TABLE IF NOT EXISTS `queue_jobs_failed` (
                `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
                `connection` varchar(64) NOT NULL,
                `queue` varchar(64) NOT NULL,
                `payload` text NOT NULL,
                `exception` text NOT NULL,
                `failed_at` int(10) UNSIGNED NOT NULL,
                PRIMARY KEY (`id`),
                KEY `queue` (`queue`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
            CLI::write('Tabella queue_jobs_failed creata', 'green');
        } else {
            CLI::write('Tabella queue_jobs_failed gia esistente', 'yellow');
        }
    }
}
