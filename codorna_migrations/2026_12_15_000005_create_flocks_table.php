<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bird_type_id')->constrained()->restrictOnDelete();
            $table->string('code', 60);
            $table->string('name');
            $table->enum('production_purpose', ['meat', 'eggs', 'breeding', 'other'])->default('other');
            $table->enum('sex', ['male', 'female', 'mixed', 'unknown'])->default('unknown');
            $table->date('arrival_date');
            $table->date('birth_date')->nullable();
            $table->unsignedInteger('initial_quantity');
            $table->unsignedInteger('current_quantity')->default(0);
            $table->decimal('unit_purchase_price', 14, 2)->nullable();
            $table->date('expected_sale_date')->nullable();
            $table->enum('status', ['active', 'completed', 'closed'])->default('active');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['farm_id', 'code']);
            $table->index(['farm_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flocks');
    }
};
