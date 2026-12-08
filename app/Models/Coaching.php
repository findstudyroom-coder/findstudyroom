<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDateRangeScope;

class Coaching extends Model
{
    use HasFactory, HasDateRangeScope;

    protected $guarded = ['id'];

    protected $casts = [
        'gallery_images' => 'array',
        'courses_offered' => 'array',
        'class_level' => 'array',
        'subjects' => 'array',
        'faculty_names' => 'array',
        'overview_metrics' => 'array',
        'trial_capacity_percent' => 'integer',
        'scholarship_available' => 'boolean',
        'morning_batch' => 'boolean',
        'afternoon_batch' => 'boolean',
        'evening_batch' => 'boolean',
        'weekend_batch' => 'boolean',
        'demo_class_available' => 'boolean',
        'status' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Clean and filter submitted overview metric cards so only populated items are saved.
     */
    public static function normalizeOverviewMetrics($metrics): array
    {
        if (!is_array($metrics)) {
            return [];
        }

        $clean = [];
        foreach ($metrics as $item) {
            if (!is_array($item)) {
                continue;
            }
            $value = trim((string)($item['value'] ?? ''));
            $label = trim((string)($item['label'] ?? ''));
            $subtitle = trim((string)($item['subtitle'] ?? ''));

            if ($value !== '' || $label !== '' || $subtitle !== '') {
                $clean[] = [
                    'value'    => $value,
                    'label'    => $label,
                    'subtitle' => $subtitle,
                ];
            }
        }

        return array_values($clean);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    public function getLogoUrlAttribute()
    {
        return \App\Services\ImageService::resolveUrl(
            $this->logo,
            'https://ui-avatars.com/api/?name=' . urlencode($this->coaching_name) . '&background=0ea5e9&color=fff'
        );
    }

    public function getCoverImageUrlAttribute()
    {
        return \App\Services\ImageService::resolveUrl(
            $this->cover_image,
            'https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=1200&q=80'
        );
    }

    public function classes()
    {
        return $this->hasMany(CommandoClass::class, 'coaching_id');
    }

    public function instructors()
    {
        return $this->hasMany(CommandoInstructor::class, 'coaching_id');
    }

    public function schedules()
    {
        return $this->hasMany(CommandoSchedule::class, 'coaching_id');
    }

    public function trials()
    {
        return $this->hasMany(CommandoTrial::class, 'coaching_id');
    }

    public function plans()
    {
        return $this->hasMany(CommandoPlan::class, 'coaching_id');
    }

    public function galleries()
    {
        return $this->hasMany(CommandoGallery::class, 'coaching_id');
    }

    public function admins()
    {
        return $this->hasMany(Admin::class, 'coaching_id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'coaching_id');
    }

    public function leads()
    {
        return $this->hasMany(CoachingLead::class, 'coaching_id');
    }
}
