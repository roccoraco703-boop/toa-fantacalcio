<?php

namespace Modules\Core\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';

    protected $allowedFields = [
        'key',
        'value'
    ];

    protected $useTimestamps = true;
}