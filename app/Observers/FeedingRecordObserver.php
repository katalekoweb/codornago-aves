<?php

namespace App\Observers;

use App\Models\FeedingRecord;
use App\Models\FeedStock;
use App\Services\FeedStockAlertService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FeedingRecordObserver
{
    public function __construct(
        private readonly FeedStockAlertService $alertService,
    ) {}

    public function created(FeedingRecord $record): void
    {
        $this->applyStockDelta(
            farmId: (int) $record->farm_id,
            feedId: (int) $record->feed_id,
            deltaKg: -1 * (float) $record->quantity_kg,
            isConsumption: true,
        );
    }

    public function updated(FeedingRecord $record): void
    {
        $oldFarmId = (int) $record->getOriginal('farm_id');
        $oldFeedId = (int) $record->getOriginal('feed_id');
        $oldQty = (float) $record->getOriginal('quantity_kg');

        $newFarmId = (int) $record->farm_id;
        $newFeedId = (int) $record->feed_id;
        $newQty = (float) $record->quantity_kg;

        if ($oldFarmId === $newFarmId && $oldFeedId === $newFeedId) {
            $consumptionDelta = $newQty - $oldQty;

            $this->applyStockDelta(
                farmId: $newFarmId,
                feedId: $newFeedId,
                deltaKg: -1 * $consumptionDelta,
                isConsumption: $consumptionDelta > 0,
            );

            return;
        }

        $this->applyStockDelta($oldFarmId, $oldFeedId, $oldQty, isConsumption: false);
        $this->applyStockDelta($newFarmId, $newFeedId, -1 * $newQty, isConsumption: true);
    }

    public function deleted(FeedingRecord $record): void
    {
        $this->applyStockDelta(
            farmId: (int) $record->farm_id,
            feedId: (int) $record->feed_id,
            deltaKg: (float) $record->quantity_kg,
            isConsumption: false,
        );
    }

    private function applyStockDelta(
        int $farmId,
        int $feedId,
        float $deltaKg,
        bool $isConsumption,
    ): void {
        if (abs($deltaKg) < 0.0001) {
            return;
        }

        /** @var array{stock: ?FeedStock, previous: float, current: float} $result */
        $result = DB::transaction(function () use ($farmId, $feedId, $deltaKg): array {
            $stock = FeedStock::query()
                ->where('farm_id', $farmId)
                ->where('feed_id', $feedId)
                ->lockForUpdate()
                ->first();

            if (! $stock) {
                if ($deltaKg < 0) {
                    throw ValidationException::withMessages([
                        'quantity_kg' => 'Não existe registo de stock para esta ração nesta exploração.',
                    ]);
                }

                $created = FeedStock::query()->create([
                    'farm_id' => $farmId,
                    'feed_id' => $feedId,
                    'quantity_kg' => round($deltaKg, 2),
                    'minimum_quantity_kg' => 0,
                ]);

                return [
                    'stock' => $created,
                    'previous' => 0.0,
                    'current' => (float) $created->quantity_kg,
                ];
            }

            $previousQuantity = (float) $stock->quantity_kg;
            $nextQuantity = round($previousQuantity + $deltaKg, 2);

            if ($nextQuantity < 0) {
                throw ValidationException::withMessages([
                    'quantity_kg' => sprintf(
                        'Stock insuficiente (disponível: %s kg).',
                        number_format($previousQuantity, 2, ',', '.')
                    ),
                ]);
            }

            $stock->update([
                'quantity_kg' => $nextQuantity,
            ]);

            return [
                'stock' => $stock->fresh(),
                'previous' => $previousQuantity,
                'current' => $nextQuantity,
            ];
        });

        if ($isConsumption && $result['stock'] instanceof FeedStock) {
            $this->alertService->evaluateAfterConsumption(
                stock: $result['stock'],
                previousQuantityKg: $result['previous'],
                newQuantityKg: $result['current'],
            );
        }
    }
}
