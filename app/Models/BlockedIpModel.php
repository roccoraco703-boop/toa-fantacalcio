<?php

namespace App\Models;

use CodeIgniter\Model;

class BlockedIpModel extends Model
{
    protected $table = 'blocked_ips';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ip_address', 'reason', 'blocked_until', 'created_at'];
    protected $useTimestamps = false;
}
