<?php

namespace App\Models;

use App\Services\ImageService;
use App\Traits\HasDateRangeScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CoachingInstitute extends Model
{
    use HasFactory, HasDateRangeScope;

    protected $guarded = ['id'];

    protected static bool $bootstrapped = false;

    protected $casts = [
        'is_verified' => 'boolean',
        'is_featured' => 'boolean',
        'status' => 'boolean',
        'rating' => 'float',
        'review_count' => 'integer',
        'rating_breakdown' => 'array',
        'exam_tags' => 'array',
        'quick_metrics' => 'array',
        'about_cards' => 'array',
        'courses' => 'array',
        'faculty' => 'array',
        'featured_facilities' => 'array',
        'facility_tags' => 'array',
        'gallery' => 'array',
        'result_stats' => 'array',
        'toppers' => 'array',
        'enquiry_settings' => 'array',
        'section_meta' => 'array',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Ensure separated coaching institute tables exist and default content is populated once.
     */
    public static function ensureReady(): void
    {
        if (static::$bootstrapped) {
            return;
        }
        static::$bootstrapped = true;

        try {
            if (!Schema::hasTable('coaching_institutes')) {
                Schema::create('coaching_institutes', function (Blueprint $table) {
                    $table->id();
                    $table->string('name');
                    $table->string('slug')->unique();
                    $table->boolean('is_verified')->default(true);
                    $table->boolean('is_featured')->default(false);
                    $table->boolean('status')->default(true);
                    $table->decimal('rating', 3, 1)->default(4.8);
                    $table->unsignedInteger('review_count')->default(0);
                    $table->json('rating_breakdown')->nullable();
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
                    $table->string('cover_image', 500)->nullable();
                    $table->string('logo', 500)->nullable();
                    $table->text('tagline')->nullable();
                    $table->json('exam_tags')->nullable();
                    $table->json('quick_metrics')->nullable();
                    $table->string('about_heading')->nullable();
                    $table->text('about_intro')->nullable();
                    $table->text('about_specialization')->nullable();
                    $table->json('about_cards')->nullable();
                    $table->json('courses')->nullable();
                    $table->json('faculty')->nullable();
                    $table->json('featured_facilities')->nullable();
                    $table->json('facility_tags')->nullable();
                    $table->json('gallery')->nullable();
                    $table->string('results_subtitle')->nullable();
                    $table->json('result_stats')->nullable();
                    $table->json('toppers')->nullable();
                    $table->json('enquiry_settings')->nullable();
                    $table->json('section_meta')->nullable();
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
                    $table->json('custom_answers')->nullable();
                    $table->string('source', 60)->default('website_sidebar');
                    $table->string('status', 40)->default('New');
                    $table->timestamps();
                });
            }

            if (Schema::hasTable('coaching_institutes') && !Schema::hasColumn('coaching_institutes', 'enquiry_settings')) {
                Schema::table('coaching_institutes', function (Blueprint $table) {
                    $table->json('enquiry_settings')->nullable()->after('toppers');
                });
            }

            if (Schema::hasTable('coaching_institutes') && !Schema::hasColumn('coaching_institutes', 'section_meta')) {
                Schema::table('coaching_institutes', function (Blueprint $table) {
                    $table->json('section_meta')->nullable()->after('enquiry_settings');
                });
            }

            if (Schema::hasTable('coaching_institute_enquiries') && !Schema::hasColumn('coaching_institute_enquiries', 'custom_answers')) {
                Schema::table('coaching_institute_enquiries', function (Blueprint $table) {
                    $table->json('custom_answers')->nullable()->after('message');
                });
            }

            if (Schema::hasTable('coaching_institutes') && static::count() === 0) {
                (new \Database\Seeders\CoachingInstituteSeeder())->run();
            }
        } catch (\Throwable $e) {
            // Leave cleanly if DB unavailable
        }
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    public function reviews()
    {
        return $this->hasMany(CoachingInstituteReview::class)->latest();
    }

    public function activeReviews()
    {
        return $this->hasMany(CoachingInstituteReview::class)->where('status', true)->latest();
    }

    public function enquiries()
    {
        return $this->hasMany(CoachingInstituteEnquiry::class)->latest();
    }

    public function getCoverImageUrlAttribute(): string
    {
        return ImageService::resolveUrl(
            $this->cover_image,
            'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1600&auto=format&fit=crop'
        );
    }

    public function getLogoUrlAttribute(): string
    {
        return ImageService::resolveUrl(
            $this->logo,
            'https://images.unsplash.com/photo-1532012197267-da84d127e765?q=80&w=800&auto=format&fit=crop'
        );
    }

    public function getPublicUrlAttribute(): string
    {
        return route('coaching-institute.show', $this->slug);
    }

    public function getMapLinkAttribute(): string
    {
        if (!empty($this->google_map_url)) {
            return $this->google_map_url;
        }

        $query = trim(implode(' ', array_filter([$this->name, $this->address, $this->city, $this->state])));
        return 'https://www.google.com/maps/search/?api=1&query=' . urlencode($query ?: 'India');
    }

    public function getFullLocationAttribute(): string
    {
        return collect([$this->address, $this->city, $this->state, $this->pincode])
            ->filter(fn ($v) => trim((string) $v) !== '')
            ->implode(', ');
    }

    public static function resolveMediaUrl(?string $path, ?string $fallback = null): string
    {
        return ImageService::resolveUrl(
            $path,
            $fallback ?: 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop'
        );
    }

    /**
     * Normalized counselling/enquiry form configuration with safe defaults.
     */
    public function getEnquiryConfigAttribute(): array
    {
        $raw = is_array($this->enquiry_settings) ? $this->enquiry_settings : [];
        $modes = $raw['learning_modes'] ?? ['Offline', 'Online', 'Hybrid'];
        if (is_string($modes)) {
            $modes = array_values(array_filter(array_map('trim', explode(',', $modes))));
        }
        if (empty($modes)) {
            $modes = ['Offline', 'Online', 'Hybrid'];
        }

        return [
            'badge_text' => trim((string) ($raw['badge_text'] ?? '')) ?: 'Free Academic Counselling',
            'heading' => trim((string) ($raw['heading'] ?? '')) ?: 'Get Free Counselling / Enquire Now',
            'subtitle' => trim((string) ($raw['subtitle'] ?? '')) ?: 'Get course details and batch information directly from the institute.',
            'button_text' => trim((string) ($raw['button_text'] ?? '')) ?: 'Submit Enquiry',
            'success_message' => trim((string) ($raw['success_message'] ?? '')) ?: "Your request for {$this->name} has been received. A counsellor will call you shortly.",
            'image' => $raw['image'] ?? null,
            'learning_modes' => array_values($modes),
            'show_message' => array_key_exists('show_message', $raw) ? (bool) $raw['show_message'] : true,
            'custom_fields' => is_array($raw['custom_fields'] ?? null) ? $raw['custom_fields'] : [],
        ];
    }

    /**
     * Optional header banner/counsellor image URL for the enquiry form card.
     */
    public function getEnquiryImageUrlAttribute(): ?string
    {
        $path = trim((string) ($this->enquiry_config['image'] ?? ''));
        return $path !== '' ? ImageService::resolveUrl($path) : null;
    }

    /**
     * Resolve customizable heading & subtitle for any institute page section with sensible defaults.
     */
    public function sectionText(string $key, string $defaultHeading, string $defaultSubtitle = ''): array
    {
        $meta = is_array($this->section_meta) ? ($this->section_meta[$key] ?? []) : [];

        return [
            'heading' => trim((string) ($meta['heading'] ?? '')) ?: $defaultHeading,
            'subtitle' => trim((string) ($meta['subtitle'] ?? '')) ?: $defaultSubtitle,
        ];
    }
}

