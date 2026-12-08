<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasDateRangeScope;

class HomeBanner extends Model
{
    use HasFactory, HasDateRangeScope;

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
        'mobile_bg_img',
        'order_no',
        'start_date',
        'end_date',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
        'order_no' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Get properly formatted image URL for background
     */
    public function getImageUrlAttribute(): string
    {
        return \App\Services\ImageService::resolveUrl(
            $this->bg_img,
            'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop'
        );
    }

    /**
     * Get properly formatted mobile background image URL (falls back to desktop image)
     */
    public function getMobileImageUrlAttribute(): string
    {
        $source = !empty(trim((string) $this->mobile_bg_img))
            ? $this->mobile_bg_img
            : $this->bg_img;

        return \App\Services\ImageService::resolveUrl(
            $source,
            'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=2000&auto=format&fit=crop'
        );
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
