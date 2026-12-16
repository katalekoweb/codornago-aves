<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FeedingSchedule extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'flock_id', 'feed_id', 'name', 'feeding_time', 'planned_quantity_kg', 'frequency', 'days_of_week', 'starts_on', 'ends_on', 'is_active', 'created_by'];
    protected function casts(): array { return ['planned_quantity_kg' => 'decimal:3', 'days_of_week' => 'array', 'starts_on' => 'date', 'ends_on' => 'date', 'is_active' => 'boolean']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function feed(): BelongsTo { return $this->belongsTo(Feed::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function records(): HasMany { return $this->hasMany(FeedingRecord::class); }
}
