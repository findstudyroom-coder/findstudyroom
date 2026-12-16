<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoachingInstituteReview extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'rating' => 'float',
        'is_verified' => 'boolean',
        'status' => 'boolean',
    ];

    public function institute()
    {
        return $this->belongsTo(CoachingInstitute::class, 'coaching_institute_id');
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->student_name));
        $first = mb_substr($words[0] ?? 'S', 0, 1);
        $second = isset($words[1]) ? mb_substr($words[1], 0, 1) : '';
        return mb_strtoupper($first . $second);
    }
}

