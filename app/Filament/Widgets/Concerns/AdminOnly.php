<?php

declare(strict_types=1);

namespace App\Filament\Widgets\Concerns;

use App\Enums\Role;

/** Números do prêmio: só a organização vê. */
trait AdminOnly
{
    public static function canView(): bool
    {
        return auth()->user()?->role === Role::Admin;
    }
}
