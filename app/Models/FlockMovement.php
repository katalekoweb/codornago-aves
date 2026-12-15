<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlockMovement extends Model
{
    use HasFactory;
    use BelongsToFarm;
    
    protected $fillable = ['farm_id', 'flock_id', 'movement_type', 'quantity', 'movement_at', 'reason', 'notes', 'created_by'];
    protected function casts(): array { return ['quantity' => 'integer', 'movement_at' => 'datetime']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
