<?php

namespace App\Observers;

use App\Models\Flock;
use App\Models\FlockMovement;
use Illuminate\Support\Facades\DB;

class FlockMovementObserver
{
    public function created(FlockMovement $movement): void
    {
        DB::transaction(function () use ($movement): void {
            $delta = $this->signedDelta($movement->movement_type, (int) $movement->quantity);
            $this->applyDeltaToFlock((int) $movement->flock_id, $delta);
        });
    }

    public function updated(FlockMovement $movement): void
    {
        DB::transaction(function () use ($movement): void {
            $oldFlockId = (int) $movement->getOriginal('flock_id');
            $newFlockId = (int) $movement->flock_id;

            $oldDelta = $this->signedDelta(
                (string) $movement->getOriginal('movement_type'),
                (int) $movement->getOriginal('quantity'),
            );
            $newDelta = $this->signedDelta(
                (string) $movement->movement_type,
                (int) $movement->quantity,
            );

            if ($oldFlockId === $newFlockId) {
                // Mesmo lote: aplica apenas a diferença líquida
                $this->applyDeltaToFlock($newFlockId, $newDelta - $oldDelta);
            } else {
                // Mudou de lote: desfaz no lote antigo e aplica no novo
                $this->applyDeltaToFlock($oldFlockId, -$oldDelta);
                $this->applyDeltaToFlock($newFlockId, $newDelta);
            }
        });
    }

    public function deleted(FlockMovement $movement): void
    {
        // Se o model usar SoftDeletes e foi apenas um soft delete, evita duplicar se for restaurado depois
        if (method_exists($movement, 'isForceDeleting') && ! $movement->isForceDeleting()) {
            DB::transaction(function () use ($movement): void {
                $delta = $this->signedDelta($movement->movement_type, (int) $movement->quantity);
                $this->applyDeltaToFlock((int) $movement->flock_id, -$delta);
            });

            return;
        }

        DB::transaction(function () use ($movement): void {
            $delta = $this->signedDelta($movement->movement_type, (int) $movement->quantity);
            $this->applyDeltaToFlock((int) $movement->flock_id, -$delta);
        });
    }

    public function restored(FlockMovement $movement): void
    {
        DB::transaction(function () use ($movement): void {
            $delta = $this->signedDelta($movement->movement_type, (int) $movement->quantity);
            $this->applyDeltaToFlock((int) $movement->flock_id, $delta);
        });
    }

    private function signedDelta(string $type, int $quantity): int
    {
        $qty = abs($quantity);

        return match ($type) {
            'entry' => $qty,
            'mortality', 'culled', 'sale' => -$qty,
            default => 0,
        };
    }

    private function applyDeltaToFlock(int $flockId, int $delta): void
    {
        if ($flockId <= 0 || $delta === 0) {
            return;
        }

        // Sem global scopes para garantir que o admin ou contexto não bloqueie a leitura/atualização do lote
        $flock = Flock::query()
            ->withoutGlobalScopes()
            ->lockForUpdate()
            ->find($flockId);

        if (! $flock) {
            return;
        }

        $nextQuantity = max(0, (int) $flock->current_quantity + $delta);

        $flock->update([
            'current_quantity' => $nextQuantity,
        ]);
    }
}
