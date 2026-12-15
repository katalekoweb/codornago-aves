<?php

namespace App\Filament\Concerns;

use Illuminate\Contracts\Auth\Authenticatable;

trait RequiresAdminRole
{
    public static function canAccess(): bool
    {
        $user = auth()->user();

        if (! $user instanceof Authenticatable) {
            return false;
        }

        return method_exists($user, 'hasRole') && $user->hasRole('admin');
    }
}
