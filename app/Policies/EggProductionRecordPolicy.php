<?php

namespace App\Policies;

use App\Models\EggProductionRecord;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EggProductionRecordPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('producao_ovos:listar');
    }

    public function view(User $user, EggProductionRecord $record): bool
    {
        return $user->can('producao_ovos:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('producao_ovos:criar');
    }

    public function update(User $user, EggProductionRecord $record): bool
    {
        return $user->can('producao_ovos:editar');
    }

    public function delete(User $user, EggProductionRecord $record): bool
    {
        return $user->can('producao_ovos:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('producao_ovos:eliminar');
    }
}
