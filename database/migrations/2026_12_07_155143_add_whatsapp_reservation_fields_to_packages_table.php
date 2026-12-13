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
        if (! Schema::hasColumn('packages', 'whatsapp_phone')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->string('whatsapp_phone', 15)->nullable();
            });
        }

        if (! Schema::hasColumn('packages', 'whatsapp_message')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->string('whatsapp_message', 500)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('packages', 'whatsapp_phone')) {
            Schema::table('packages', function (Blueprint $table) {
                $table->dropColumn('whatsapp_phone');
            });
        }

        // Keep the message column because it may predate this migration.
    }
};
