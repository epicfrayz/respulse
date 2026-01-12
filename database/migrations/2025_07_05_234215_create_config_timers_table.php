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
        Schema::create('config_timers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger("timer_id");
            $table->foreign('timer_id')->references('id')->on('timers');

            $table->unsignedBigInteger("count_servers_in_game");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('config_timers');
    }
};
