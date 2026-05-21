<?php

namespace App\Models;

use CodeIgniter\Model;

class BackupLogModel extends Model
{
    protected $table = 'backup_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = ['type', 'path', 'status', 'size', 'message', 'created_at', 'finished_at'];
    protected $useTimestamps = false;
}
