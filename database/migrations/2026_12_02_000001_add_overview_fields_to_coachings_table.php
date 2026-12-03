<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
                if (!Schema::hasColumn('coachings', 'overview_title')) {
                    $table->string('overview_title')->nullable()->after('short_description');
                }
                if (!Schema::hasColumn('coachings', 'overview_metrics')) {
                    $table->text('overview_metrics')->nullable()->after('overview_title');
                }
                if (!Schema::hasColumn('coachings', 'trial_description')) {
                    $table->string('trial_description', 500)->nullable()->after('demo_class_available');
                }
                if (!Schema::hasColumn('coachings', 'trial_capacity_percent')) {
                    $table->unsignedTinyInteger('trial_capacity_percent')->nullable()->after('trial_description');
                }
                if (!Schema::hasColumn('coachings', 'trial_slots_note')) {
                    $table->string('trial_slots_note')->nullable()->after('trial_capacity_percent');
                }
            });

            // Seed default overview data for The Movement so existing content stays editable in DB
            $movement = DB::table('coachings')
                ->where('slug', 'the-movement')
                ->orWhere('id', 1)
                ->first();

            if ($movement && empty($movement->overview_title) && empty($movement->overview_metrics)) {
                DB::table('coachings')->where('id', $movement->id)->update([
                    'overview_title' => 'Master Your Body, Calm Your Mind',
                    'overview_metrics' => json_encode([
                        ['value' => '15+', 'label' => 'BLACK BELT INSTRUCTORS', 'subtitle' => 'Kodokan & WKF Certified'],
                        ['value' => '800+', 'label' => 'ACTIVE DISCIPLES', 'subtitle' => 'Scholars & Competitors'],
                        ['value' => '100%', 'label' => 'CLIMATE CONTROLLED', 'subtitle' => 'Continuous HEPA Filtration'],
                        ['value' => 'Steam', 'label' => 'RECOVERY THERMAL ZONE', 'subtitle' => 'Contrast Hydrotherapy'],
                    ]),
                    'trial_description' => 'Experience a full 60-minute session with zero financial commitment or cancellation fees.',
                    'trial_capacity_percent' => 85,
                    'trial_slots_note' => 'Only 3 trial slots left for this batch',
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('coachings')) {
            Schema::table('coachings', function (Blueprint $table) {
                $cols = ['overview_title', 'overview_metrics', 'trial_description', 'trial_capacity_percent', 'trial_slots_note'];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('coachings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
