<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timer_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('timer_session_id')->constrained()->cascadeOnDelete();
            $table->string('action'); // Started, Paused, Resumed, Stopped
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timer_logs');
    }
};
