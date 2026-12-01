<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('home_banners')) {
            DB::statement('ALTER TABLE `home_banners` MODIFY `highlight` VARCHAR(255) NULL, MODIFY `btn_text` VARCHAR(255) NULL, MODIFY `btn_link` VARCHAR(255) NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('home_banners')) {
            DB::statement("ALTER TABLE `home_banners` MODIFY `highlight` VARCHAR(255) NOT NULL DEFAULT '', MODIFY `btn_text` VARCHAR(255) NOT NULL DEFAULT 'Explore Now', MODIFY `btn_link` VARCHAR(255) NULL");
        }
    }
};
