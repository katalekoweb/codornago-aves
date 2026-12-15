<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('camera_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('farm_camera_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ai_detection_rule_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('flock_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('detection_type', 80);
            $table->decimal('confidence', 5, 2)->nullable();
            $table->dateTime('detected_at');
            $table->string('evidence_image_path')->nullable();
            $table->string('evidence_video_path')->nullable();
            $table->enum('status', ['new', 'reviewing', 'confirmed', 'dismissed'])->default('new');
            $table->text('description')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();

            $table->index(['farm_id', 'detected_at', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('camera_alerts');
    }
};
