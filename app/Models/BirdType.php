<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class BirdType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'image', 'scientific_name', 'description', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function flocks(): HasMany { return $this->hasMany(Flock::class); }
    public function scopeActive($query) { return $query->where('is_active', true); }

    public function getImageUrlAttribute(): string
    {
        if (filled($this->image)) {
            return Storage::url($this->image);
        }

        return asset('images/default-bird.jpg');
    }
}
