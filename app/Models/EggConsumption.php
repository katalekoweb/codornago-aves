<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EggConsumption extends Model
{
    use HasFactory;
    use BelongsToFarm;
    // use BelongsToFarm; // <- coloca aqui o teu trait que preenche farm_id automaticamente

    protected $fillable = [
        'farm_id',
        'flock_id',
        'consumption_date',
        'quantity_consumed',
        'purpose',
        'notes',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'consumption_date' => 'date',
            'quantity_consumed' => 'integer',
        ];
    }

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }

    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
