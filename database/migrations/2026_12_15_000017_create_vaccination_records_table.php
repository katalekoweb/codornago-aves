<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccination_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('flock_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vaccine_id')->constrained()->restrictOnDelete();
            $table->foreignId('vaccination_schedule_id')->nullable()->constrained()->nullOnDelete();
            $table->dateTime('administered_at');
            $table->unsignedInteger('quantity_vaccinated');
            $table->string('dosage')->nullable();
            $table->date('next_vaccination_date')->nullable();
            $table->string('administered_by')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['farm_id', 'administered_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccination_records');
    }
};
