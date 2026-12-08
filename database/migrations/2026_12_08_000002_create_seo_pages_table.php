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
        if (!Schema::hasTable('seo_pages')) {
            Schema::create('seo_pages', function (Blueprint $table) {
                $table->id();
                $table->string('page_key')->nullable()->unique();
                $table->string('entity_type', 60)->nullable();
                $table->unsignedBigInteger('entity_id')->nullable();
                $table->string('route_path')->nullable()->index();
                $table->string('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('focus_keyword')->nullable();
                $table->text('secondary_keywords')->nullable();
                $table->text('long_tail_keywords')->nullable();
                $table->string('seo_heading')->nullable();
                $table->longText('seo_content')->nullable();
                $table->json('faq_items')->nullable();
                $table->string('meta_robots', 60)->default('index, follow');
                $table->string('canonical_url')->nullable();
                $table->string('og_title')->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image')->nullable();
                $table->string('schema_type', 60)->nullable();
                $table->timestamps();

                $table->unique(['entity_type', 'entity_id'], 'seo_pages_entity_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo_pages');
    }
};
