<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedConsumption extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'flock_id', 'feed_id', 'consumption_date', 'total_quantity_kg', 'average_unit_cost', 'total_cost'];
    protected function casts(): array { return ['consumption_date' => 'date', 'total_quantity_kg' => 'decimal:3', 'average_unit_cost' => 'decimal:2', 'total_cost' => 'decimal:2']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function feed(): BelongsTo { return $this->belongsTo(Feed::class); }
}
