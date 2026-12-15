<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('farm_cameras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('farm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('location')->nullable();
            $table->string('connection_reference')->nullable();
            $table->enum('connection_type', ['rtsp', 'onvif', 'http', 'other'])->default('rtsp');
            $table->enum('status', ['active', 'inactive', 'offline'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['farm_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farm_cameras');
    }
};
