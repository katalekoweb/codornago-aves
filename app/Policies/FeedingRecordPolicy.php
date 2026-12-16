<?php

namespace App\Policies;

use App\Models\FeedingRecord;
use App\Models\User;

class FeedingRecordPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('alimentacao:listar');
    }

    public function view(User $user, FeedingRecord $feedingRecord): bool
    {
        return $user->can('alimentacao:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('alimentacao:criar');
    }

    public function update(User $user, FeedingRecord $feedingRecord): bool
    {
        return $user->can('alimentacao:editar');
    }

    public function delete(User $user, FeedingRecord $feedingRecord): bool
    {
        return $user->can('alimentacao:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('alimentacao:eliminar');
    }
}
