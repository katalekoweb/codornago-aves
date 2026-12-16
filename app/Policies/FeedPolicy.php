<?php

namespace App\Policies;

use App\Models\Feed;
use App\Models\User;

class FeedPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('racoes:listar');
    }

    public function view(User $user, Feed $feed): bool
    {
        return $user->can('racoes:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('racoes:criar');
    }

    public function update(User $user, Feed $feed): bool
    {
        return $user->can('racoes:editar');
    }

    public function delete(User $user, Feed $feed): bool
    {
        return $user->can('racoes:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('racoes:eliminar');
    }
}
