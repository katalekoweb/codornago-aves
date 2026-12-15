<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AiDetectionRule extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'name', 'detection_type', 'is_enabled', 'confidence_threshold', 'cooldown_minutes', 'configuration'];
    protected function casts(): array { return ['is_enabled' => 'boolean', 'confidence_threshold' => 'decimal:2', 'cooldown_minutes' => 'integer', 'configuration' => 'array']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function alerts(): HasMany { return $this->hasMany(CameraAlert::class); }
}
