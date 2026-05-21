<?php

namespace App\Models;

use CodeIgniter\Model;

class FailedLoginModel extends Model
{
    protected $table = 'failed_logins';
    protected $primaryKey = 'id';
    protected $allowedFields = ['ip_address', 'username', 'attempts', 'last_attempt_at', 'created_at'];
    protected $useTimestamps = false;
}
