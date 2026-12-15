<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flock_daily_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->date('record_date');
            $table->unsignedInteger('quantity_alive');
            $table->decimal('water_consumed_liters', 12, 3)->nullable();
            $table->decimal('average_weight_kg', 10, 3)->nullable();
            $table->decimal('temperature_celsius', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['flock_id', 'record_date']);
            $table->index(['farm_id', 'record_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flock_daily_records');
    }
};
