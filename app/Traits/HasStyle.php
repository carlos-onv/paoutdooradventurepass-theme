<?php

namespace App\Traits;

use Illuminate\Support\Facades\Vite;

trait HasStyle
{
    public function loadViteHmrClient(): void
    {
        if (!Vite::isRunningHot()) {
            return;
        }

        printf(
            '<script type="module" src="%1$s"></script>',
            Vite::asset('@vite/client')
        );
    }

    public function asset(string $name): string
    {
        return Vite::asset('resources/css/' . $name . '.css');
    }
}
