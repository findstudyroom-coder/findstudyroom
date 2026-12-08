<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoPage extends Model
{
    use HasFactory;

    protected $table = 'seo_pages';

    protected $fillable = [
        'page_key',
        'entity_type',
        'entity_id',
        'route_path',
        'seo_title',
        'meta_description',
        'focus_keyword',
        'secondary_keywords',
        'long_tail_keywords',
        'seo_heading',
        'seo_content',
        'faq_items',
        'meta_robots',
        'canonical_url',
        'og_title',
        'og_description',
        'og_image',
        'schema_type',
    ];

    protected $casts = [
        'faq_items' => 'array',
        'entity_id' => 'integer',
    ];

    /**
     * Get resolved OG image URL cleanly.
     */
    public function getResolvedOgImageAttribute(): ?string
    {
        if (empty(trim((string) $this->og_image))) {
            return null;
        }

        return \App\Services\ImageService::resolveUrl($this->og_image);
    }
}
