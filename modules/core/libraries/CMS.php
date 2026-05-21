<?php

namespace Modules\Core\Libraries;

class CMS
{
    public static function boot()
    {
        helper([
            'cms',
            'menu'
        ]);
    }
}