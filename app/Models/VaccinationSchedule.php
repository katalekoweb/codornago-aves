<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class VaccinationSchedule extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'flock_id', 'vaccine_id', 'scheduled_date', 'planned_quantity', 'planned_dosage', 'status', 'notes', 'created_by'];
    protected function casts(): array { return ['scheduled_date' => 'date', 'planned_quantity' => 'integer']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function vaccine(): BelongsTo { return $this->belongsTo(Vaccine::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function vaccinationRecord(): HasOne { return $this->hasOne(VaccinationRecord::class, 'vaccination_schedule_id'); }
}
