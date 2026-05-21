<?php

namespace Modules\Setup\Services;

class EnvWriterService
{
    public static function write(array $config): void
    {
        $envPath = ROOTPATH . '.env';
        $envSample = ROOTPATH . 'env';

        $content = file_exists($envSample) ? file_get_contents($envSample) : self::defaultEnv();

        $replacements = [
            '# CI_ENVIRONMENT = production' => 'CI_ENVIRONMENT = production',
            'database.default.hostname = localhost' => 'database.default.hostname = ' . ($config['hostname'] ?? 'localhost'),
            'database.default.database = ci4' => 'database.default.database = ' . ($config['database'] ?? 'toa_fantacalcio'),
            'database.default.username = root' => 'database.default.username = ' . ($config['username'] ?? 'root'),
            'database.default.password = root' => 'database.default.password = ' . ($config['password'] ?? ''),
            'database.default.DBDriver = MySQLi' => 'database.default.DBDriver = MySQLi',
            'database.default.DBPrefix =' => 'database.default.DBPrefix = ' . ($config['prefix'] ?? ''),
            '# app.baseURL = ""' => 'app.baseURL = ""',
        ];

        foreach ($replacements as $search => $replace) {
            $content = str_replace($search, $replace, $content);
        }

        file_put_contents($envPath, $content);
    }

    protected static function defaultEnv(): string
    {
        return <<<'ENV'
CI_ENVIRONMENT = development
app.baseURL = ""
database.default.hostname = localhost
database.default.database = toa_fantacalcio
database.default.username = root
database.default.password = root
database.default.DBDriver = MySQLi
database.default.DBPrefix =
ENV;
    }
}
