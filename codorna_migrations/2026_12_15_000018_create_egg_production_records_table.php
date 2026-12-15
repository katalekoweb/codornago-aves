<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('egg_production_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->date('production_date');
            $table->unsignedInteger('eggs_collected')->default(0);
            $table->unsignedInteger('broken_eggs')->default(0);
            $table->unsignedInteger('rejected_eggs')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['flock_id', 'production_date']);
            $table->index(['farm_id', 'production_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('egg_production_records');
    }
};
