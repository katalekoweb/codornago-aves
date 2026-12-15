<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlockDailyRecord extends Model
{
    use HasFactory;
    use BelongsToFarm;
    protected $fillable = ['farm_id', 'flock_id', 'record_date', 'quantity_alive', 'water_consumed_liters', 'average_weight_kg', 'temperature_celsius', 'notes', 'created_by'];
    protected function casts(): array { return ['record_date' => 'date', 'quantity_alive' => 'integer', 'water_consumed_liters' => 'decimal:3', 'average_weight_kg' => 'decimal:3', 'temperature_celsius' => 'decimal:2']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
