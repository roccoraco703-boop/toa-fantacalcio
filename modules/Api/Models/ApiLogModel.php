<?php

namespace Modules\Api\Models;

use CodeIgniter\Model;

class ApiLogModel extends Model
{
    protected $table = 'api_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'endpoint', 'method', 'ip_address', 'user_id',
        'request_body', 'response_code', 'duration_ms',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
}
