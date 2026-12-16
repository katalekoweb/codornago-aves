<?php

namespace App\Policies;

use App\Models\FeedType;
use App\Models\User;

class FeedTypePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('tipos_racao:listar');
    }

    public function view(User $user, FeedType $feedType): bool
    {
        return $user->can('tipos_racao:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('tipos_racao:criar');
    }

    public function update(User $user, FeedType $feedType): bool
    {
        return $user->can('tipos_racao:editar');
    }

    public function delete(User $user, FeedType $feedType): bool
    {
        return $user->can('tipos_racao:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('tipos_racao:eliminar');
    }
}
