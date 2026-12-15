<?php

namespace App\Models\Concerns;

use App\Models\Farm;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToFarm
{
    public static function bootBelongsToFarm(): void
    {
        static::addGlobalScope('farm', function (Builder $builder): void {
            if (! auth()->check()) {
                return;
            }

            $user = auth()->user();

            // Admin sem farm_id vê todas as granjas; admin com farm_id filtra pela exploração ativa
            if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
                if ($user->farm_id) {
                    $builder->where($builder->qualifyColumn('farm_id'), $user->farm_id);
                }

                return;
            }

            if ($user->farm_id) {
                $builder->where($builder->qualifyColumn('farm_id'), $user->farm_id);
            } else {
                $builder->whereRaw('1 = 0');
            }
        });

        static::creating(function (Model $model): void {
            if (! auth()->check()) {
                return;
            }

            $user = auth()->user();

            if ($user->farm_id) {
                $model->farm_id = $user->farm_id;
            }
        });
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function scopeWithoutFarmScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('farm');
    }
}
