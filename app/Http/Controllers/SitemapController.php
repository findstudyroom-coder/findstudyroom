<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Coaching;
use App\Models\CoachingInstitute;
use App\Models\District;
use App\Models\Library;
use App\Models\State;
use App\Models\Tutor;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SitemapController extends Controller
{
    /**
     * Render /sitemap.xml (or sitemapindex when > 50,000 URLs).
     */
    public function index(): Response
    {
        $urls = $this->collectUrls();
        $chunks = array_chunk($urls, 50000);

        if (count($chunks) <= 1) {
            return $this->renderUrlSet($urls);
        }

        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<sitemapindex xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($chunks as $i => $_) {
            $xml .= "  <sitemap>\n";
            $xml .= "    <loc>" . e(url('/sitemap-' . ($i + 1) . '.xml')) . "</loc>\n";
            $xml .= "    <lastmod>" . now()->toAtomString() . "</lastmod>\n";
            $xml .= "  </sitemap>\n";
        }
        $xml .= "</sitemapindex>";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }

    /**
     * Render paginated child sitemap /sitemap-{index}.xml.
     */
    public function page(int $index): Response
    {
        $chunks = array_chunk($this->collectUrls(), 50000);
        $idx = max(0, $index - 1);

        if (!isset($chunks[$idx])) {
            abort(404);
        }

        return $this->renderUrlSet($chunks[$idx]);
    }

    /**
     * Collect all indexable public URLs cleanly with lightweight select() projections.
     */
    protected function collectUrls(): array
    {
        $now = now()->toAtomString();
        $urls = [
            ['loc' => url('/'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('libraries.all'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('tutors.all'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('sports-hobby'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('blogs.index'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.8'],
            ['loc' => route('offer'), 'lastmod' => $now, 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('about'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('faq'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact.us'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('privacy.policy'), 'lastmod' => $now, 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        // State library pages
        foreach (State::select('id', 'name', 'updated_at')->has('libraries')->get() as $state) {
            $urls[] = [
                'loc' => route('libraries.state', Str::slug($state->name)),
                'lastmod' => optional($state->updated_at)->toAtomString() ?: $now,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // District / City library pages
        foreach (District::select('id', 'name', 'updated_at')->has('libraries')->get() as $district) {
            $urls[] = [
                'loc' => route('libraries.district', Str::slug($district->name)),
                'lastmod' => optional($district->updated_at)->toAtomString() ?: $now,
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // Library detail pages
        foreach (Library::select('id', 'slug', 'updated_at', 'created_at')->whereNotNull('slug')->where('slug', '!=', '')->get() as $library) {
            $urls[] = [
                'loc' => route('library.details', $library->slug),
                'lastmod' => optional($library->updated_at ?? $library->created_at)->toAtomString() ?: $now,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        // Tutor detail pages
        foreach (Tutor::select('id', 'slug', 'full_name', 'updated_at', 'created_at')->get() as $tutor) {
            $slug = $tutor->slug ?: Str::slug($tutor->full_name);
            if ($slug !== '') {
                $urls[] = [
                    'loc' => url('/tutor/' . $slug),
                    'lastmod' => optional($tutor->updated_at ?? $tutor->created_at)->toAtomString() ?: $now,
                    'changefreq' => 'weekly',
                    'priority' => '0.7',
                ];
            }
        }

        // Active Coaching Institute detail pages
        if (Schema::hasTable('coachings')) {
            foreach (Coaching::select('id', 'slug', 'updated_at', 'created_at')->where('status', 1)->withinDateRange()->whereNotNull('slug')->get() as $coaching) {
                $loc = $coaching->slug === 'the-movement'
                    ? route('the-movement')
                    : route('coaching.show', $coaching->slug);
                $urls[] = [
                    'loc' => $loc,
                    'lastmod' => optional($coaching->updated_at ?? $coaching->created_at)->toAtomString() ?: $now,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        // Separated Academic Coaching Institutes
        if (Schema::hasTable('coaching_institutes')) {
            $urls[] = ['loc' => route('coaching-institute.index'), 'lastmod' => $now, 'changefreq' => 'daily', 'priority' => '0.9'];
            foreach (CoachingInstitute::select('id', 'slug', 'updated_at', 'created_at')->active()->withinDateRange()->whereNotNull('slug')->get() as $inst) {
                $urls[] = [
                    'loc' => route('coaching-institute.show', $inst->slug),
                    'lastmod' => optional($inst->updated_at ?? $inst->created_at)->toAtomString() ?: $now,
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ];
            }
        }

        // Published Blog posts
        foreach (Blog::select('id', 'slug', 'updated_at', 'published_at', 'created_at')->where('status', 'published')->whereNotNull('slug')->get() as $blog) {
            $urls[] = [
                'loc' => route('blogs.show', $blog->slug),
                'lastmod' => optional($blog->updated_at ?? $blog->published_at ?? $blog->created_at)->toAtomString() ?: $now,
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ];
        }

        // Deduplicate by exact URL
        $unique = [];
        foreach ($urls as $item) {
            $unique[$item['loc']] = $item;
        }

        return array_values($unique);
    }

    /**
     * Render a valid XML urlset document.
     */
    protected function renderUrlSet(array $urls): Response
    {
        $xml = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
        $xml .= "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . e($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . e($url['lastmod']) . "</lastmod>\n";
            $xml .= "    <changefreq>" . e($url['changefreq']) . "</changefreq>\n";
            $xml .= "    <priority>" . e($url['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= "</urlset>";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=utf-8']);
    }
}
