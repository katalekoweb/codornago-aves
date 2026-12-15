<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationSetting extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'user_id', 'sms_enabled', 'email_enabled', 'whatsapp_enabled', 'phone_number', 'email_address', 'enabled_events'];
    protected function casts(): array { return ['sms_enabled' => 'boolean', 'email_enabled' => 'boolean', 'whatsapp_enabled' => 'boolean', 'enabled_events' => 'array']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
