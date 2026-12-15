<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vaccine extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'manufacturer', 'disease_prevented', 'administration_method', 'recommended_dosage', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function vaccinationSchedules(): HasMany { return $this->hasMany(VaccinationSchedule::class); }
    public function vaccinationRecords(): HasMany { return $this->hasMany(VaccinationRecord::class); }
}
