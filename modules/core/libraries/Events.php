<?php

namespace Modules\Core\Libraries;

class Events
{
    protected static array $listeners = [];

    /**
     * Registra un listener per un evento.
     */
    public static function on(string $event, callable $callback): void
    {
        if (!isset(self::$listeners[$event])) {
            self::$listeners[$event] = [];
        }

        self::$listeners[$event][] = $callback;
    }

    /**
     * Esegue tutti i listener registrati per un evento.
     */
    public static function trigger(string $event, mixed $data = null): void
    {
        if (!isset(self::$listeners[$event])) {
            return;
        }

        foreach (self::$listeners[$event] as $callback) {
            $callback($data);
        }
    }

    /**
     * Rimuove tutti i listener per un evento.
     */
    public static function off(string $event): void
    {
        unset(self::$listeners[$event]);
    }
}
