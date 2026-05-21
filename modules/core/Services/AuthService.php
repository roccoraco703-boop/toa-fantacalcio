<?php

namespace Modules\Core\Services;

use CodeIgniter\Shield\Entities\User;

class AuthService
{
    /**
     * Restituisce l'utente loggato o null.
     */
    public static function user(): ?User
    {
        return auth()->user();
    }

    /**
     * Verifica se l'utente è loggato.
     */
    public static function isLoggedIn(): bool
    {
        return auth()->loggedIn();
    }

    /**
     * Verifica se l'utente appartiene a un gruppo.
     */
    public static function inGroup(string $group): bool
    {
        $user = self::user();

        return $user && $user->inGroup($group);
    }
}
