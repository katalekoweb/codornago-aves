<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Feed extends Model
{
    use HasFactory;
    use BelongsToFarm;
    
    protected $fillable = ['farm_id', 'feed_type_id', 'name', 'manufacturer', 'protein_percentage', 'unit_price_per_kg', 'composition', 'description', 'is_active', 'created_by'];
    protected function casts(): array { return ['protein_percentage' => 'decimal:2', 'unit_price_per_kg' => 'decimal:2', 'is_active' => 'boolean']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function feedType(): BelongsTo { return $this->belongsTo(FeedType::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function stocks(): HasMany { return $this->hasMany(FeedStock::class); }
    public function feedingSchedules(): HasMany { return $this->hasMany(FeedingSchedule::class); }
    public function feedingRecords(): HasMany { return $this->hasMany(FeedingRecord::class); }
    public function consumptions(): HasMany { return $this->hasMany(FeedConsumption::class); }
}
