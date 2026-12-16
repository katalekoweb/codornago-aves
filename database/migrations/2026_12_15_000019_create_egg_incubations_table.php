<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('egg_incubations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_flock_id')->nullable()->constrained('flocks')->nullOnDelete();
            $table->foreignId('hatched_flock_id')->nullable()->constrained('flocks')->nullOnDelete();

            $table->string('batch_code', 60)->nullable();
            $table->string('incubator_name', 120)->nullable();

            $table->date('incubation_start_date');
            $table->date('expected_hatch_date');
            $table->date('actual_hatch_date')->nullable();

            $table->unsignedInteger('eggs_incubated');
            $table->unsignedInteger('chicks_hatched')->default(0);
            $table->unsignedInteger('unhatched_eggs')->default(0);
            $table->unsignedInteger('dead_chicks')->default(0);

            $table->string('status', 30)->default('incubating'); // incubating, hatched, cancelled
            $table->text('notes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['farm_id', 'status']);
            $table->index(['farm_id', 'incubation_start_date']);
            $table->index('expected_hatch_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('egg_incubations');
    }
};
