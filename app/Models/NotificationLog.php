<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationLog extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'user_id', 'camera_alert_id', 'channel', 'recipient', 'subject', 'message', 'status', 'provider_message_id', 'error_message', 'sent_at'];
    protected function casts(): array { return ['sent_at' => 'datetime']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function cameraAlert(): BelongsTo { return $this->belongsTo(CameraAlert::class); }
}
