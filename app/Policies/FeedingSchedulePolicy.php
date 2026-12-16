<?php

namespace App\Policies;

use App\Models\FeedingSchedule;
use App\Models\User;

class FeedingSchedulePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('horarios_alimentacao:listar');
    }

    public function view(User $user, FeedingSchedule $feedingSchedule): bool
    {
        return $user->can('horarios_alimentacao:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('horarios_alimentacao:criar');
    }

    public function update(User $user, FeedingSchedule $feedingSchedule): bool
    {
        return $user->can('horarios_alimentacao:editar');
    }

    public function delete(User $user, FeedingSchedule $feedingSchedule): bool
    {
        return $user->can('horarios_alimentacao:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('horarios_alimentacao:eliminar');
    }
}
