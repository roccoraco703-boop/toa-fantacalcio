<?php

namespace Modules\Setup\Services;

class RequirementService
{
    public static function check(): array
    {
        $checks = [
            ['label' => 'PHP >= 8.2', 'status' => version_compare(PHP_VERSION, '8.2.0', '>='), 'value' => PHP_VERSION],
            ['label' => 'Extension: intl', 'status' => extension_loaded('intl')],
            ['label' => 'Extension: mbstring', 'status' => extension_loaded('mbstring')],
            ['label' => 'Extension: openssl', 'status' => extension_loaded('openssl')],
            ['label' => 'Extension: curl', 'status' => extension_loaded('curl')],
            ['label' => 'Extension: fileinfo', 'status' => extension_loaded('fileinfo')],
            ['label' => 'Extension: mysqli', 'status' => extension_loaded('mysqli')],
            ['label' => 'Extension: json', 'status' => extension_loaded('json')],
            ['label' => 'Extension: gd or imagick', 'status' => extension_loaded('gd') || extension_loaded('imagick')],
            ['label' => 'Mod Rewrite', 'status' => function_exists('apache_get_modules') ? in_array('mod_rewrite', apache_get_modules()) : true],
            ['label' => 'Writable: writable/', 'status' => is_writable(WRITEPATH)],
            ['label' => 'Writable: public/uploads/', 'status' => is_writable(ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads') || @mkdir(ROOTPATH . 'public' . DIRECTORY_SEPARATOR . 'uploads', 0755, true)],
            ['label' => 'Writable: public/', 'status' => is_writable(ROOTPATH . 'public')],
        ];

        $allPassed = array_reduce($checks, fn ($carry, $c) => $carry && $c['status'], true);

        return ['passed' => $allPassed, 'checks' => $checks];
    }
}
