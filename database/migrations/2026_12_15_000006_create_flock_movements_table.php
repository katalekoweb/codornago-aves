<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->enum('movement_type', [
                'entry', 'birth', 'mortality', 'sale', 'transfer_in',
                'transfer_out', 'slaughter', 'disposal', 'adjustment_in', 'adjustment_out'
            ]);
            $table->unsignedInteger('quantity');
            $table->dateTime('movement_at');
            $table->string('reason')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['farm_id', 'movement_at']);
            $table->index(['flock_id', 'movement_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flock_movements');
    }
};
