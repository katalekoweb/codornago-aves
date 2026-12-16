<?php

namespace App\Policies;

use App\Models\FeedStock;
use App\Models\User;

class FeedStockPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('stock_racao:listar');
    }

    public function view(User $user, FeedStock $feedStock): bool
    {
        return $user->can('stock_racao:visualizar');
    }

    public function create(User $user): bool
    {
        return $user->can('stock_racao:criar');
    }

    public function update(User $user, FeedStock $feedStock): bool
    {
        return $user->can('stock_racao:editar');
    }

    public function delete(User $user, FeedStock $feedStock): bool
    {
        return $user->can('stock_racao:eliminar');
    }

    public function deleteAny(User $user): bool
    {
        return $user->can('stock_racao:eliminar');
    }
}
