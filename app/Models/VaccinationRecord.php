<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VaccinationRecord extends Model
{
    use HasFactory, BelongsToFarm;

    protected $fillable = ['farm_id', 'flock_id', 'vaccine_id', 'vaccination_schedule_id', 'administered_at', 'quantity_vaccinated', 'dosage', 'next_vaccination_date', 'administered_by', 'notes', 'created_by'];
    protected function casts(): array
    {
        return ['administered_at' => 'datetime', 'quantity_vaccinated' => 'integer', 'next_vaccination_date' => 'date'];
    }
    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class);
    }
    public function flock(): BelongsTo
    {
        return $this->belongsTo(Flock::class);
    }
    public function vaccine(): BelongsTo
    {
        return $this->belongsTo(Vaccine::class);
    }
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(VaccinationSchedule::class, 'vaccination_schedule_id');
    }
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function vaccinationSchedule(): BelongsTo
    {
        return $this->belongsTo(VaccinationSchedule::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
