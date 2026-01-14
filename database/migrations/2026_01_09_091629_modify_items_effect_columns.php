<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Rename old string effect column -> effect_description (optional)
            $table->renameColumn('effect', 'effect_description');

            // Add new numeric effect_value
            $table->integer('effect_value')->nullable()->after('type');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Revert to original schema
            $table->renameColumn('effect_description', 'effect');
            $table->dropColumn('effect_value');
        });
    }
};
