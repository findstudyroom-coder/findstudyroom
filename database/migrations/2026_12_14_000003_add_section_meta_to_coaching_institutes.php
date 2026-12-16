<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coaching_institutes') && !Schema::hasColumn('coaching_institutes', 'section_meta')) {
            Schema::table('coaching_institutes', function (Blueprint $table) {
                $table->json('section_meta')->nullable()->after('enquiry_settings');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('coaching_institutes') && Schema::hasColumn('coaching_institutes', 'section_meta')) {
            Schema::table('coaching_institutes', function (Blueprint $table) {
                $table->dropColumn('section_meta');
            });
        }
    }
};
