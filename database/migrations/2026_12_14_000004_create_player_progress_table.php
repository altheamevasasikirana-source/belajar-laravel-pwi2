<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('game_case_id')->constrained('game_cases')->cascadeOnDelete();
            $table->string('ending_achieved', 150);
            $table->text('notes')->nullable();
            $table->timestamp('played_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'game_case_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_progress');
    }
};
