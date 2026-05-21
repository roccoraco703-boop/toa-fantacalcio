<?php

namespace Modules\Core\Libraries;

class Notification
{
    protected static array $messages = [];

    public static function add(string $type, string $message): void
    {
        self::$messages[] = [
            'type'    => $type,
            'message' => $message,
            'time'    => date('Y-m-d H:i:s'),
        ];
    }

    public static function success(string $message): void
    {
        self::add('success', $message);
    }

    public static function error(string $message): void
    {
        self::add('error', $message);
    }

    public static function warning(string $message): void
    {
        self::add('warning', $message);
    }

    public static function info(string $message): void
    {
        self::add('info', $message);
    }

    public static function all(): array
    {
        return self::$messages;
    }

    public static function clear(): void
    {
        self::$messages = [];
    }
}
