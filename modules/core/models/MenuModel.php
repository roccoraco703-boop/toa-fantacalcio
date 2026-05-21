<?php

namespace Modules\Core\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menus';

    protected $allowedFields = [
        'title',
        'url',
        'position',
        'sort_order',
    ];

    protected $useTimestamps = false;
}
