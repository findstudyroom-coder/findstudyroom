<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeBanner extends Model
{
    use HasFactory;

    protected $table = 'home_banners';

    protected $fillable = [
        'tag',
        'tag_border',
        'title_pre',
        'highlight',
        'title_post',
        'btn_text',
        'btn_link',
        'bg_img',
        'order_no',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'order_no' => 'integer',
    ];

    /**
     * Get properly formatted image URL for background
     */
    public function getImageUrlAttribute(): string
    {
        $img = trim((string)$this->bg_img);
        if (empty($img)) {
            return 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop';
        }

        if (str_starts_with($img, 'http://') || str_starts_with($img, 'https://')) {
            return $img;
        }

        return asset($img);
    }

    /**
     * Get properly formatted linking URL
     */
    public function getLinkUrlAttribute(): string
    {
        $link = trim((string)$this->btn_link);
        if (empty($link)) {
            return url('/');
        }

        if (str_starts_with($link, 'http://') || str_starts_with($link, 'https://') || str_starts_with($link, '#')) {
            return $link;
        }

        return url('/' . ltrim($link, '/'));
    }
}
