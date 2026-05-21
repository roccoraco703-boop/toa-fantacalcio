<?php

namespace Modules\Core\Models;

use CodeIgniter\Model;

class SeasonModel extends Model
{
    protected $table = 'seasons';

    protected $allowedFields = [
        'name',
        'active',
        'starts_at',
        'ends_at',
    ];

    protected $useTimestamps = true;
}
