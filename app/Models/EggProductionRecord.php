<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EggProductionRecord extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'flock_id', 'production_date', 'eggs_collected', 'broken_eggs', 'rejected_eggs', 'notes', 'created_by'];
    protected function casts(): array { return ['production_date' => 'date', 'eggs_collected' => 'integer', 'broken_eggs' => 'integer', 'rejected_eggs' => 'integer']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
