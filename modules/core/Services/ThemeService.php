<?php

namespace Modules\Core\Services;

class ThemeService
{
    /**
     * Restituisce il tema attivo dal DB.
     */
    public static function active(): string
    {
        return setting('active_theme') ?: 'frontend';
    }

    /**
     * Restituisce il path completo del layout attivo.
     */
    public static function layout(string $layout = 'main'): string
    {
        return 'themes/' . self::active() . '/layouts/' . $layout;
    }

    /**
     * Renderizza una view dentro il tema attivo.
     */
    public static function render(string $view, array $data = []): string
    {
        $data['theme'] = self::active();

        return view(
            'themes/' . self::active() . '/pages/' . $view,
            $data
        );
    }
}
