<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedStock extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'feed_id', 'quantity_kg', 'minimum_quantity_kg'];
    protected function casts(): array { return ['quantity_kg' => 'decimal:3', 'minimum_quantity_kg' => 'decimal:3']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function feed(): BelongsTo { return $this->belongsTo(Feed::class); }
}
