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
        Schema::table('desa_buttons', function (Blueprint $table) {
            $table->boolean('is_led')->default(false)->after('is_blinking');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('desa_buttons', function (Blueprint $table) {
            $table->dropColumn('is_led');
        });
    }
};
