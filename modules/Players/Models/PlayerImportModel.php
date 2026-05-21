<?php

namespace Modules\Players\Models;

use CodeIgniter\Model;

class PlayerImportModel extends Model
{
    protected $table = 'players_imports';

    protected $allowedFields = [
        'provider',
        'file_path',
        'records_count',
        'status',
        'log',
        'imported_at',
    ];

    protected $useTimestamps = true;
}
