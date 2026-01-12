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
        Schema::create('timer_settings', function (Blueprint $table) {
            $table->id();

            // id таймера
            $table->unsignedBigInteger('timer_id');
            $table->foreign('timer_id')->references('id')->on('timers');

            // id боссов
            $table->unsignedBigInteger('entity_id');
            $table->foreign('entity_id')->references('id')->on('timer_entities');

            // index сервера\канала
            $table->unsignedBigInteger('index_server');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timer_settings');
    }
};
