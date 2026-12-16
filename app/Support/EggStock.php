<?php

namespace App\Support;

use App\Models\EggConsumption;
use App\Models\EggIncubation;
use App\Models\EggProductionRecord;
use App\Models\EggSale;

class EggStock
{
    /**
     * Calcula o total de ovos disponíveis em stock.
     *
     * @param  int|null  $flockId  Opcional: filtra pelo lote se indicado
     * @param  int|null  $ignoreConsumptionId  Ignora o próprio registo em edição
     * @param  int|null  $ignoreSaleId  Ignora a própria venda em edição
     * @param  int|null  $ignoreIncubationId  Ignora a própria incubação em edição
     */
    public static function available(
        ?int $flockId = null,
        ?int $ignoreConsumptionId = null,
        ?int $ignoreSaleId = null,
        ?int $ignoreIncubationId = null,
    ): int {
        // Como os models usam o teu trait de farm_id (global scope), já vem filtrado pela exploração ativa.
        $produced = (int) EggProductionRecord::query()
            ->when($flockId, fn ($q) => $q->where('flock_id', $flockId))
            ->selectRaw('COALESCE(SUM(eggs_collected - broken_eggs - rejected_eggs), 0) as total')
            ->value('total');

        $sold = (int) EggSale::query()
            ->when($ignoreSaleId, fn ($q) => $q->whereKeyNot($ignoreSaleId))
            ->sum('quantity_sold');

        $consumed = (int) EggConsumption::query()
            ->when($flockId, fn ($q) => $q->where('flock_id', $flockId))
            ->when($ignoreConsumptionId, fn ($q) => $q->whereKeyNot($ignoreConsumptionId))
            ->sum('quantity_consumed');

        $incubated = (int) EggIncubation::query()
            ->when($flockId, fn ($q) => $q->where('source_flock_id', $flockId))
            ->when($ignoreIncubationId, fn ($q) => $q->whereKeyNot($ignoreIncubationId))
            ->sum('eggs_incubated');

        return max(0, $produced - $sold - $consumed - $incubated);
    }
}
