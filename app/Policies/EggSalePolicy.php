<?php

namespace App\Policies;

use App\Models\EggSale;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class EggSalePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->can('vendas_ovos:listar');
    }

    public function view(User $user, EggSale $sale): bool
    {
        return $user->can('vendas_ovos:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('vendas_ovos:criar');
    }

    public function update(User $user, EggSale $sale): bool
    {
        return $user->can('vendas_ovos:editar');
    }

    public function delete(User $user, EggSale $sale): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }

    public function restore(User $user, EggSale $sale): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }

    public function restoreAny(User $user): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }

    public function forceDelete(User $user, EggSale $sale): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }

    public function forceDeleteAny(User $user): bool
    {
        return $user->can('vendas_ovos:eliminar');
    }
}
