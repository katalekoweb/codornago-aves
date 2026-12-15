<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_consumptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feed_id')->constrained()->restrictOnDelete();
            $table->date('consumption_date');
            $table->decimal('total_quantity_kg', 14, 3)->default(0);
            $table->decimal('average_unit_cost', 14, 2)->nullable();
            $table->decimal('total_cost', 14, 2)->default(0);
            $table->timestamps();

            $table->unique(['flock_id', 'feed_id', 'consumption_date']);
            $table->index(['farm_id', 'consumption_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_consumptions');
    }
};
