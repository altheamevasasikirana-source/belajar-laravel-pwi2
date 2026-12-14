<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_cases', function (Blueprint $table) {
            $table->string('marker_name', 100)->nullable()->after('case_code');
            $table->string('object_3d_name', 150)->nullable()->after('title');
            $table->text('info_text')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('game_cases', function (Blueprint $table) {
            $table->dropColumn(['marker_name', 'object_3d_name', 'info_text']);
        });
    }
};
