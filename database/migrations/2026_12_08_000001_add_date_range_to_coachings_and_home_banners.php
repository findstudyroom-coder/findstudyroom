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
        if (Schema::hasTable('coachings')) {
            Schema::table('coachings', function (Blueprint $table) {
                if (!Schema::hasColumn('coachings', 'start_date')) {
                    $table->date('start_date')->nullable()->after('status');
                }
                if (!Schema::hasColumn('coachings', 'end_date')) {
                    $table->date('end_date')->nullable()->after('start_date');
                }
            });
        }

        if (Schema::hasTable('home_banners')) {
            Schema::table('home_banners', function (Blueprint $table) {
                if (!Schema::hasColumn('home_banners', 'start_date')) {
                    $table->date('start_date')->nullable()->after('order_no');
                }
                if (!Schema::hasColumn('home_banners', 'end_date')) {
                    $table->date('end_date')->nullable()->after('start_date');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('coachings')) {
            Schema::table('coachings', function (Blueprint $table) {
                $cols = array_filter(['start_date', 'end_date'], fn ($c) => Schema::hasColumn('coachings', $c));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('home_banners')) {
            Schema::table('home_banners', function (Blueprint $table) {
                $cols = array_filter(['start_date', 'end_date'], fn ($c) => Schema::hasColumn('home_banners', $c));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
