<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farm_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->foreignId('egg_sale_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->string('category', 100);
            $table->string('description');
            $table->decimal('amount', 14, 2);
            $table->dateTime('transaction_at');
            $table->enum('payment_method', ['cash', 'bank_transfer', 'card', 'mobile_money', 'other'])->nullable();
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('paid');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['farm_id', 'type', 'transaction_at']);
            $table->index(['egg_sale_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farm_transactions');
    }
};
