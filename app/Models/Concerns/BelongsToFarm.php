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

            if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
                $activeFarmId = session('active_farm_id');

                if ($activeFarmId) {
                    $builder->where($builder->qualifyColumn('farm_id'), $activeFarmId);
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
            if (! empty($model->farm_id) || ! auth()->check()) {
                return;
            }

            $user = auth()->user();

            if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
                if ($activeFarmId = session('active_farm_id')) {
                    $model->farm_id = $activeFarmId;
                }

                return;
            }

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
