<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flock extends Model
{
    use HasFactory, SoftDeletes;
    use BelongsToFarm;
    
    protected $fillable = ['farm_id', 'bird_type_id', 'code', 'name', 'production_purpose', 'sex', 'arrival_date', 'birth_date', 'initial_quantity', 'current_quantity', 'unit_purchase_price', 'expected_sale_date', 'status', 'notes', 'created_by'];
    protected function casts(): array { return ['arrival_date' => 'date', 'birth_date' => 'date', 'expected_sale_date' => 'date', 'initial_quantity' => 'integer', 'current_quantity' => 'integer', 'unit_purchase_price' => 'decimal:2']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function birdType(): BelongsTo { return $this->belongsTo(BirdType::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function movements(): HasMany { return $this->hasMany(FlockMovement::class); }
    public function dailyRecords(): HasMany { return $this->hasMany(FlockDailyRecord::class); }
    public function feedingSchedules(): HasMany { return $this->hasMany(FeedingSchedule::class); }
    public function feedingRecords(): HasMany { return $this->hasMany(FeedingRecord::class); }
    public function feedConsumptions(): HasMany { return $this->hasMany(FeedConsumption::class); }
    public function vaccinationSchedules(): HasMany { return $this->hasMany(VaccinationSchedule::class); }
    public function vaccinationRecords(): HasMany { return $this->hasMany(VaccinationRecord::class); }
    public function eggProductionRecords(): HasMany { return $this->hasMany(EggProductionRecord::class); }
    public function cameraAlerts(): HasMany { return $this->hasMany(CameraAlert::class); }
}
