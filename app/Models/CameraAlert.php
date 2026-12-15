<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CameraAlert extends Model
{
    use HasFactory;
    protected $fillable = ['farm_id', 'farm_camera_id', 'ai_detection_rule_id', 'flock_id', 'title', 'detection_type', 'confidence', 'detected_at', 'evidence_image_path', 'evidence_video_path', 'status', 'description', 'reviewed_by', 'reviewed_at'];
    protected function casts(): array { return ['confidence' => 'decimal:2', 'detected_at' => 'datetime', 'reviewed_at' => 'datetime']; }
    public function farm(): BelongsTo { return $this->belongsTo(Farm::class); }
    public function camera(): BelongsTo { return $this->belongsTo(FarmCamera::class, 'farm_camera_id'); }
    public function detectionRule(): BelongsTo { return $this->belongsTo(AiDetectionRule::class, 'ai_detection_rule_id'); }
    public function flock(): BelongsTo { return $this->belongsTo(Flock::class); }
    public function reviewer(): BelongsTo { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function notificationLogs() { return $this->hasMany(NotificationLog::class); }
}
