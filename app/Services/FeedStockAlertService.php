<?php

namespace App\Services;

use App\Models\FeedStock;
use App\Models\User;
use App\Notifications\LowFeedStockNotification;
use Illuminate\Support\Collection;

class FeedStockAlertService
{
    public function evaluateAfterConsumption(
        FeedStock $stock,
        float $previousQuantityKg,
        float $newQuantityKg,
    ): void {
        $minimumKg = (float) $stock->minimum_quantity_kg;

        if ($minimumKg <= 0 && $newQuantityKg > 0) {
            return;
        }

        $wasAboveZero = $previousQuantityKg > 0;
        $isNowZeroOrLess = $newQuantityKg <= 0;

        $wasAboveMinimum = $previousQuantityKg > $minimumKg;
        $isNowAtOrBelowMinimum = $newQuantityKg <= $minimumKg;

        $shouldNotifyOutOfStock = $wasAboveZero && $isNowZeroOrLess;
        $shouldNotifyLowStock = ! $shouldNotifyOutOfStock && $wasAboveMinimum && $isNowAtOrBelowMinimum;

        if (! $shouldNotifyOutOfStock && ! $shouldNotifyLowStock) {
            return;
        }

        $stock->loadMissing(['farm', 'feed']);

        $recipients = $this->resolveRecipients($stock);

        if ($recipients->isEmpty()) {
            return;
        }

        foreach ($recipients as $recipient) {
            $recipient->notify(new LowFeedStockNotification(
                stock: $stock,
                isOutOfStock: $shouldNotifyOutOfStock,
            ));
        }
    }

    /**
     * @return Collection<int, User>
     */
    private function resolveRecipients(FeedStock $stock): Collection
    {
        // Adapta este filtro à tua relação entre User e Farm (ex.: farm_users / farms).
        // Aqui notificamos utilizadores com permissão de ver stock ou gerir alertas.
        return User::query()
            ->where(function ($query) {
                $query->permission('stock_racao:visualizar')
                    ->orPermission('alertas:listar');
            })
            ->get();
    }
}
