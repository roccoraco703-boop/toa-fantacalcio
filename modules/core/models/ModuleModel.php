<?php

namespace Modules\Core\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table = 'modules';

    protected $allowedFields = [
        'name',
        'slug',
        'version',
        'enabled',
    ];

    protected $useTimestamps = true;
}
