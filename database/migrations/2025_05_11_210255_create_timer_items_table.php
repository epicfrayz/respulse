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
        Schema::create('timer_items', function (Blueprint $table) {

            /*
            name
            location
            datetime(секунды)
            respawn(секунды)
            */

            $table->id();

            $table->unsignedBigInteger("timer_id");
            $table->foreign('timer_id')->references('id')->on('timers');

            $table->string("name");

            $table->unsignedBigInteger("entityId");
            $table->foreign('entityId')->references('id')->on('timer_entities');
            
            // index сервера\канала
            $table->unsignedBigInteger('index_server');
            
            // $table->string("location");
            $table->boolean('state')->default(false);
            $table->dateTime("respawn");
            // $table->string("respawn");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timer_items');
    }
};
