<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feed_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('feed_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity_kg', 14, 3)->default(0);
            $table->decimal('minimum_quantity_kg', 14, 3)->default(0);
            $table->timestamps();

            $table->unique(['farm_id', 'feed_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feed_stocks');
    }
};
