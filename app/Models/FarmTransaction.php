<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FarmTransaction extends Model
{
    use HasFactory, BelongsToFarm;
    
    protected $fillable = ['farm_id', 'egg_sale_id', 'type', 'category', 'description', 'amount', 'transaction_at', 'payment_method', 'status', 'notes', 'created_by'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'transaction_at' => 'datetime']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function eggSale(): BelongsTo { return $this->belongsTo(EggSale::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
}
