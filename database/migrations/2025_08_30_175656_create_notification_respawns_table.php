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
        Schema::create('notification_respawns', function (Blueprint $table) {
            $table->id();

            // id таймера
            $table->unsignedBigInteger("timer_id");
            $table->foreign('timer_id')->references('id')->on('timers');

            // id таймера с боссом
            $table->unsignedBigInteger('timer_item_id')->constrained()->onDelete('cascade');
            $table->foreign('timer_item_id')->references('id')->on('timer_items');

            // время оповещения
            $table->dateTime("datetime");

            // состояние. Отправили или нет
            $table->boolean('state');

            // последний элемент или нет
            $table->boolean('is_last');

            // Текст оповещения
            $table->text('text');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notification_respawns');
    }
};
