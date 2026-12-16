<?php

namespace App\Models;

use App\Models\Concerns\BelongsToFarm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EggSale extends Model
{
    use HasFactory, BelongsToFarm;
    protected $fillable = ['farm_id', 'sale_number', 'customer_name', 'sale_date', 'quantity_sold', 'unit_price', 'discount', 'total_amount', 'payment_status', 'notes', 'created_by'];
    protected function casts(): array { return ['sale_date' => 'datetime', 'quantity_sold' => 'integer', 'unit_price' => 'decimal:2', 'discount' => 'decimal:2', 'total_amount' => 'decimal:2']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function transaction() { return $this->hasOne(FarmTransaction::class); }
}
