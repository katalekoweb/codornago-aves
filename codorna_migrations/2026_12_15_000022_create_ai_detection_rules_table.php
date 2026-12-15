<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_detection_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('detection_type', [
                'fighting', 'abnormal_behavior', 'suspected_illness', 'dirtiness',
                'intrusion', 'possible_mortality', 'overcrowding', 'other'
            ]);
            $table->boolean('is_enabled')->default(true);
            $table->decimal('confidence_threshold', 5, 2)->default(75.00);
            $table->unsignedInteger('cooldown_minutes')->default(10);
            $table->json('configuration')->nullable();
            $table->timestamps();

            $table->index(['farm_id', 'detection_type', 'is_enabled']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_detection_rules');
    }
};
