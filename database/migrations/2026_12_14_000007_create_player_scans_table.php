<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Satu baris per pemain per halaman. Scan berulang menambah scan_count, tidak menambah baris.
    public function up(): void
    {
        Schema::create('player_scans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_case_id')->constrained()->cascadeOnDelete();
            $table->timestamp('first_scanned_at')->nullable();
            $table->timestamp('last_scanned_at')->nullable();
            $table->unsignedInteger('scan_count')->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'game_case_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_scans');
    }
};
