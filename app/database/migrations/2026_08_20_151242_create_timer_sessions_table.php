<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('timer_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('status')->default('stopped'); // stopped, running, paused
            $table->integer('accumulated_time')->default(0); // in seconds
            $table->integer('last_started_at')->nullable(); // unix timestamp for easy math
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timer_sessions');
    }
};
