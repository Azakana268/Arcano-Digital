<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tarot_readings', function (Blueprint $table) {
            $table->string('deck_name')->default('mazo_placeholder')->after('question');
        });

        Schema::table('tarot_reading_cards', function (Blueprint $table) {
            $table->string('image_path_snapshot')->nullable()->after('meaning_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('tarot_reading_cards', function (Blueprint $table) {
            $table->dropColumn('image_path_snapshot');
        });

        Schema::table('tarot_readings', function (Blueprint $table) {
            $table->dropColumn('deck_name');
        });
    }
};
