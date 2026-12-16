<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoachingInstituteEnquiry extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'custom_answers' => 'array',
    ];

    public const STATUSES = ['New', 'Contacted', 'Interested', 'Converted', 'Closed'];

    public function institute()
    {
        return $this->belongsTo(CoachingInstitute::class, 'coaching_institute_id');
    }
}

