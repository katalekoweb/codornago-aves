<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;


class EggIncubation extends Model
{
    use HasFactory;
    use BelongsToFarm;

    protected $fillable = [
        'farm_id',
        'source_flock_id',
        'hatched_flock_id',
        'batch_code',
        'incubator_name',
        'incubation_start_date',
        'expected_hatch_date',
        'actual_hatch_date',
        'eggs_incubated',
        'chicks_hatched',
        'unhatched_eggs',
        'dead_chicks',
        'status',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'incubation_start_date' => 'date',
            'expected_hatch_date' => 'date',
            'actual_hatch_date' => 'date',
            'eggs_incubated' => 'integer',
            'chicks_hatched' => 'integer',
            'unhatched_eggs' => 'integer',
            'dead_chicks' => 'integer',
        ];
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function sourceFlock(): BelongsTo
    {
        return $this->belongsTo(Flock::class, 'source_flock_id');
    }

    public function hatchedFlock(): BelongsTo
    {
        return $this->belongsTo(Flock::class, 'hatched_flock_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Taxa de eclosão (%): pintos nascidos / ovos incubados.
     */
    protected function hatchRate(): Attribute
    {
        return Attribute::get(function (): float {
            if ($this->eggs_incubated <= 0) {
                return 0.0;
            }

            return round(($this->chicks_hatched / $this->eggs_incubated) * 100, 2);
        });
    }

    /**
     * Regista a eclosão e cria automaticamente um novo lote com os pintos nascidos.
     *
     * @param  array<string, mixed>  $data
     */
    public function hatchAndCreateFlock(array $data): Flock
    {
        return DB::transaction(function () use ($data): Flock {
            $chicksHatched = (int) ($data['chicks_hatched'] ?? 0);
            $unhatchedEggs = (int) ($data['unhatched_eggs'] ?? 0);
            $deadChicks = (int) ($data['dead_chicks'] ?? 0);
            $actualHatchDate = $data['actual_hatch_date'] ?? now()->toDateString();

            $flockName = filled($data['flock_name'] ?? null)
                ? (string) $data['flock_name']
                : ('Lote ' . ($this->batch_code ?: ('INC-' . $this->id)) . ' (' . now()->parse($actualHatchDate)->format('d/m/Y') . ')');

            // Ajusta os nomes das colunas abaixo para corresponderem exatamente ao teu model Flock
            $flockAttributes = [
                'farm_id' => $this->farm_id,
                'name' => $flockName,
                'initial_quantity' => $chicksHatched,
                'current_quantity' => $chicksHatched,
                'birth_date' => $actualHatchDate,
                'created_by' => auth()->id() ?? $this->created_by,
            ];

            if (filled($data['bird_type_id'] ?? null)) {
                $flockAttributes['bird_type_id'] = (int) $data['bird_type_id'];
            }

            $flock = Flock::query()->create($flockAttributes);

            $this->update([
                'actual_hatch_date' => $actualHatchDate,
                'chicks_hatched' => $chicksHatched,
                'unhatched_eggs' => $unhatchedEggs,
                'dead_chicks' => $deadChicks,
                'hatched_flock_id' => $flock->id,
                'status' => 'hatched',
            ]);

            return $flock;
        });
    }


    protected static function booted(): void
    {
        static::creating(function (EggIncubation $incubation): void {
            $date = $incubation->incubation_start_date
                ? Carbon::parse($incubation->incubation_start_date)
                : now();

            $farmId = $incubation->farm_id ? (int) $incubation->farm_id : null;

            if (blank($incubation->batch_code)) {
                $incubation->batch_code = static::generateBatchCode(
                    farmId: $farmId,
                    referenceDate: $date,
                );

                return;
            }

            $exists = static::when($farmId, fn($q) => $q->where('farm_id', $farmId))
                ->where('batch_code', $incubation->batch_code)
                ->exists();

            if ($exists) {
                $incubation->batch_code = static::generateBatchCode(
                    farmId: $farmId,
                    referenceDate: $date,
                );
            }
        });
    }

    public static function generateBatchCode(?int $farmId = null, ?Carbon $referenceDate = null): string
    {
        $date = ($referenceDate ?? now())->format('dmY'); // Dia + Mês + Ano (ex.: 16122026)
        $prefix = "INC-{$date}-";

        return DB::transaction(function () use ($farmId, $prefix): string {
            $query = static::where('batch_code', 'like', $prefix . '%')
                ->lockForUpdate();

            if ($farmId) {
                $query->where('farm_id', $farmId);
            }

            $lastCode = $query
                ->orderByDesc('batch_code')
                ->value('batch_code');

            $nextNumber = 1;

            if ($lastCode && preg_match('/(\d+)$/', (string) $lastCode, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }

            return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }
}
