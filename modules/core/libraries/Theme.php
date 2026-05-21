<?php

namespace Modules\Core\Libraries;

class Theme
{
    public static function render($view, $data = [])
    {
        echo view('themes/frontend/' . $view, $data);
    }
}