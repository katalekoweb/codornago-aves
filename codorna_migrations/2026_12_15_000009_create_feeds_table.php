<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feed_type_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('manufacturer')->nullable();
            $table->decimal('protein_percentage', 5, 2)->nullable();
            $table->decimal('unit_price_per_kg', 14, 2)->nullable();
            $table->text('composition')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['farm_id', 'feed_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeds');
    }
};
