<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('coaching_institutes') && !Schema::hasColumn('coaching_institutes', 'enquiry_settings')) {
            Schema::table('coaching_institutes', function (Blueprint $table) {
                $table->json('enquiry_settings')->nullable()->after('toppers');
            });
        }

        if (Schema::hasTable('coaching_institute_enquiries') && !Schema::hasColumn('coaching_institute_enquiries', 'custom_answers')) {
            Schema::table('coaching_institute_enquiries', function (Blueprint $table) {
                $table->json('custom_answers')->nullable()->after('message');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('coaching_institutes') && Schema::hasColumn('coaching_institutes', 'enquiry_settings')) {
            Schema::table('coaching_institutes', function (Blueprint $table) {
                $table->dropColumn('enquiry_settings');
            });
        }

        if (Schema::hasTable('coaching_institute_enquiries') && Schema::hasColumn('coaching_institute_enquiries', 'custom_answers')) {
            Schema::table('coaching_institute_enquiries', function (Blueprint $table) {
                $table->dropColumn('custom_answers');
            });
        }
    }
};
