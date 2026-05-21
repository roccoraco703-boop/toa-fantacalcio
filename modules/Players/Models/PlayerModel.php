<?php

namespace Modules\Players\Models;

use CodeIgniter\Model;

class PlayerModel extends Model
{
    protected $table = 'players';

    protected $allowedFields = [
        'external_id',
        'name',
        'team',
        'role',
        'price',
        'injured',
        'photo',
    ];

    protected $useTimestamps = true;
}
