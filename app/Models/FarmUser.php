<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class FarmUser extends Pivot
{
    protected $table = 'farm_users';
    public $incrementing = true;
    protected $fillable = ['farm_id', 'user_id', 'role', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
}
