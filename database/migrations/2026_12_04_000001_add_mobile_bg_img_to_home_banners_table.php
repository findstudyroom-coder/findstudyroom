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
        if (Schema::hasTable('home_banners') && !Schema::hasColumn('home_banners', 'mobile_bg_img')) {
            Schema::table('home_banners', function (Blueprint $table) {
                $table->string('mobile_bg_img')->nullable()->after('bg_img');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('home_banners') && Schema::hasColumn('home_banners', 'mobile_bg_img')) {
            Schema::table('home_banners', function (Blueprint $table) {
                $table->dropColumn('mobile_bg_img');
            });
        }
    }
};
