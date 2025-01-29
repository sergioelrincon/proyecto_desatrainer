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
        Schema::table('instructions', function (Blueprint $table) {
            $table->foreignId('desa_button_id')
                  ->nullable()
                  ->constrained('desa_buttons')
                  ->nullOnDelete()->after('audio_file');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instructions', function (Blueprint $table) {
            $table->dropForeign(['desa_button_id']);
            $table->dropColumn('desa_button_id');
        });
    }
};