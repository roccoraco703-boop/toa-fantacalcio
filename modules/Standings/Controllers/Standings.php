<?php

namespace Modules\Standings\Controllers;

use App\Controllers\BaseController;

class Standings extends BaseController
{
    public function index()
    {
        return view('Modules\Standings\Views\index', [
            'title' => 'Classifica',
        ]);
    }
}
