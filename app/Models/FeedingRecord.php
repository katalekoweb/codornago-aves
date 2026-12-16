<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingRecord extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'flock_id', 'feed_id', 'feeding_schedule_id', 'fed_at', 'quantity_kg', 'notes', 'created_by'];
    protected function casts(): array { return ['fed_at' => 'datetime', 'quantity_kg' => 'decimal:3']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function feed(): BelongsTo { return $this->belongsTo(Feed::class); }
    public function feedingSchedule(): BelongsTo { return $this->belongsTo(FeedingSchedule::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
