<?php

if (! function_exists('main_menu')) {

    function main_menu()
    {
        $db = db_connect();

        return $db->table('menus')
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResult();
    }
}