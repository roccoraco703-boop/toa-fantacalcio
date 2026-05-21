<?php

namespace Modules\Realtime\Models;

use CodeIgniter\Model;

class RateLimitModel extends Model
{
    protected $table = 'rate_limits';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'identifier',
        'type',
        'count',
        'window_start',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
}
