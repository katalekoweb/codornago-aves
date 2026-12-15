<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FarmCamera extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'name', 'location', 'connection_reference', 'connection_type', 'status', 'notes'];
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function alerts(): HasMany { return $this->hasMany(CameraAlert::class); }
}
