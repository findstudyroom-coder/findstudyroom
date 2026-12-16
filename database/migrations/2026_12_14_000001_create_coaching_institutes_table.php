<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('coaching_institutes')) {
            Schema::create('coaching_institutes', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug')->unique();
                $table->boolean('is_verified')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->boolean('status')->default(true);

                // Rating & Review Summary
                $table->decimal('rating', 3, 1)->default(4.8);
                $table->unsignedInteger('review_count')->default(0);
                $table->json('rating_breakdown')->nullable();

                // Location & Contact
                $table->string('city', 120)->nullable();
                $table->string('state', 120)->nullable();
                $table->string('address', 500)->nullable();
                $table->string('landmark', 255)->nullable();
                $table->string('pincode', 20)->nullable();
                $table->string('map_area_label', 255)->nullable();
                $table->text('google_map_url')->nullable();
                $table->string('established_year', 20)->nullable();
                $table->string('phone', 30)->nullable();
                $table->string('email')->nullable();
                $table->string('website')->nullable();
                $table->string('opening_hours', 255)->nullable();

                // Hero & Overview
                $table->string('cover_image', 500)->nullable();
                $table->string('logo', 500)->nullable();
                $table->text('tagline')->nullable();
                $table->json('exam_tags')->nullable();
                $table->json('quick_metrics')->nullable();

                // About Section
                $table->string('about_heading')->nullable();
                $table->text('about_intro')->nullable();
                $table->text('about_specialization')->nullable();
                $table->json('about_cards')->nullable();

                // Structured Repeatable Content Sections
                $table->json('courses')->nullable();
                $table->json('faculty')->nullable();
                $table->json('featured_facilities')->nullable();
                $table->json('facility_tags')->nullable();
                $table->json('gallery')->nullable();

                // Results & Toppers
                $table->string('results_subtitle')->nullable();
                $table->json('result_stats')->nullable();
                $table->json('toppers')->nullable();

                // Visibility Window & Optional SEO overrides
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('seo_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('coaching_institute_reviews')) {
            Schema::create('coaching_institute_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coaching_institute_id')->constrained('coaching_institutes')->cascadeOnDelete();
                $table->string('student_name');
                $table->string('batch_label')->nullable();
                $table->string('review_date_label', 60)->nullable();
                $table->decimal('rating', 2, 1)->default(5.0);
                $table->text('comment');
                $table->boolean('is_verified')->default(true);
                $table->boolean('status')->default(true);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('coaching_institute_enquiries')) {
            Schema::create('coaching_institute_enquiries', function (Blueprint $table) {
                $table->id();
                $table->foreignId('coaching_institute_id')->constrained('coaching_institutes')->cascadeOnDelete();
                $table->string('student_name');
                $table->string('phone', 30);
                $table->string('interested_course')->nullable();
                $table->string('learning_mode', 50)->default('Offline');
                $table->text('message')->nullable();
                $table->string('source', 60)->default('website_sidebar');
                $table->string('status', 40)->default('New');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('coaching_institute_enquiries');
        Schema::dropIfExists('coaching_institute_reviews');
        Schema::dropIfExists('coaching_institutes');
    }
};

