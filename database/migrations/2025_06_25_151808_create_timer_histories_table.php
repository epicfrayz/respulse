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
        Schema::create('timer_histories', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('timer_id')->constrained()->onDelete('cascade');
            $table->foreign('timer_id')->references('id')->on('timers');

            $table->unsignedBigInteger('entity_id')->constrained()->onDelete('cascade');
            $table->foreign('entity_id')->references('id')->on('timer_entities');

            $table->unsignedBigInteger('index_server');

            $table->unsignedBigInteger('user_id')->constrained()->onDelete('set null');
            $table->foreign('user_id')->references('id')->on('users');

            $table->string('action'); // create, update, delete и т.д.
            $table->json('old_data')->nullable(); // предыдущие значения
            $table->json('new_data')->nullable(); // новые значения
            $table->text('changes')->nullable(); // описание изменений автоматическое
            $table->text('text_changes')->nullable(); // описание изменений ручное
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timer_histories');
    }
};
/*

*/
