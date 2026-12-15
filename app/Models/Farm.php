<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farm extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['country_id', 'owner_id', 'name', 'type', 'email', 'phone', 'tax_number', 'address', 'description', 'status'];

    public function country(): BelongsTo { return $this->belongsTo(Country::class); }
    public function owner(): BelongsTo { return $this->belongsTo(User::class, 'owner_id'); }
    public function users(): BelongsToMany { return $this->belongsToMany(User::class, 'farm_users')->using(FarmUser::class)->withPivot(['id', 'role', 'is_active'])->withTimestamps(); }
    public function flocks(): HasMany { return $this->hasMany(Flock::class); }
    public function flockMovements(): HasMany { return $this->hasMany(FlockMovement::class); }
    public function flockDailyRecords(): HasMany { return $this->hasMany(FlockDailyRecord::class); }
    public function feeds(): HasMany { return $this->hasMany(Feed::class); }
    public function feedStocks(): HasMany { return $this->hasMany(FeedStock::class); }
    public function feedingSchedules(): HasMany { return $this->hasMany(FeedingSchedule::class); }
    public function feedingRecords(): HasMany { return $this->hasMany(FeedingRecord::class); }
    public function feedConsumptions(): HasMany { return $this->hasMany(FeedConsumption::class); }
    public function schedules(): HasMany { return $this->hasMany(FarmSchedule::class); }
    public function vaccinationSchedules(): HasMany { return $this->hasMany(VaccinationSchedule::class); }
    public function vaccinationRecords(): HasMany { return $this->hasMany(VaccinationRecord::class); }
    public function eggProductionRecords(): HasMany { return $this->hasMany(EggProductionRecord::class); }
    public function eggSales(): HasMany { return $this->hasMany(EggSale::class); }
    public function transactions(): HasMany { return $this->hasMany(FarmTransaction::class); }
    public function cameras(): HasMany { return $this->hasMany(FarmCamera::class); }
    public function aiDetectionRules(): HasMany { return $this->hasMany(AiDetectionRule::class); }
    public function cameraAlerts(): HasMany { return $this->hasMany(CameraAlert::class); }
    public function notificationSettings(): HasMany { return $this->hasMany(NotificationSetting::class); }
    public function notificationLogs(): HasMany { return $this->hasMany(NotificationLog::class); }

    public function getCurrencyCodeAttribute(): ?string { return $this->country?->currency_code; }
    public function getCurrencySymbolAttribute(): ?string { return $this->country?->currency_symbol; }
}
