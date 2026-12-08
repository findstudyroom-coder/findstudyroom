<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Coaching;
use App\Models\District;
use App\Models\Library;
use App\Models\SeoPage;
use App\Models\State;
use App\Models\Tutor;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoPageController extends Controller
{
    /**
     * Core website static/listing page definitions for SEO management.
     */
    protected function corePageDefinitions(): array
    {
        return [
            ['page_key' => 'home', 'label' => 'Homepage', 'route_path' => '/', 'url' => url('/')],
            ['page_key' => 'libraries.index', 'label' => 'All Libraries Listing', 'route_path' => '/all-libraries', 'url' => route('libraries.all')],
            ['page_key' => 'tutors.index', 'label' => 'All Tutors Listing', 'route_path' => '/all-tutors', 'url' => route('tutors.all')],
            ['page_key' => 'coachings.index', 'label' => 'Coaching & Hobby Listing', 'route_path' => '/sports-and-hobby', 'url' => route('sports-hobby')],
            ['page_key' => 'blogs.index', 'label' => 'Blogs Index Page', 'route_path' => '/blog', 'url' => route('blogs.index')],
            ['page_key' => 'about', 'label' => 'About FindStudyRoom', 'route_path' => '/about', 'url' => route('about')],
            ['page_key' => 'faq', 'label' => 'FAQ Page', 'route_path' => '/faq', 'url' => route('faq')],
            ['page_key' => 'contact', 'label' => 'Contact Us Page', 'route_path' => '/contact-us', 'url' => route('contact.us')],
            ['page_key' => 'privacy', 'label' => 'Privacy Policy Page', 'route_path' => '/privacy-policy', 'url' => route('privacy.policy')],
            ['page_key' => 'offer', 'label' => 'Library Listing Offer', 'route_path' => '/offer', 'url' => route('offer')],
        ];
    }

    /**
     * List all managed & auto-generated SEO pages with search and type filter.
     */
    public function index(Request $request)
    {
        $overrides = SeoService::hasTable() ? SeoPage::all() : collect();
        $byKey = $overrides->whereNotNull('page_key')->keyBy('page_key');
        $byEntity = $overrides->whereNotNull('entity_type')->keyBy(fn ($item) => $item->entity_type . ':' . $item->entity_id);

        $rows = collect();

        foreach ($this->corePageDefinitions() as $def) {
            $ov = $byKey->get($def['page_key']);
            $fallback = $this->resolveCoreFallback($def['page_key']);
            $rows->push($this->buildSummaryRow(
                'Core',
                $def['label'],
                $def['url'],
                $def['page_key'],
                null,
                null,
                $def['route_path'],
                $ov,
                $fallback
            ));
        }

        foreach (Library::with(['state:id,name', 'district:id,name'])->select('id', 'name', 'slug', 'location', 'city_id', 'state_id', 'facilities', 'descriptions', 'open_time', 'close_time', 'price', 'phone', 'images', 'latitude', 'longitude', 'pincode')->latest()->get() as $lib) {
            $ov = $byEntity->get('Library:' . $lib->id);
            $rows->push($this->buildSummaryRow(
                'Library',
                $lib->name,
                route('library.details', $lib->slug ?: $lib->id),
                null,
                'Library',
                $lib->id,
                '/library/' . ($lib->slug ?: $lib->id),
                $ov,
                SeoService::forLibraryDetail($lib)
            ));
        }

        if (Schema::hasTable('coachings')) {
            foreach (Coaching::select('id', 'coaching_name', 'slug', 'coaching_type', 'city', 'state', 'area_locality', 'full_address', 'landmark', 'pincode', 'short_description', 'description', 'mobile_number', 'cover_image')->latest()->get() as $c) {
                $ov = $byEntity->get('Coaching:' . $c->id);
                $url = $c->slug === 'the-movement' ? route('the-movement') : route('coaching.show', $c->slug ?: $c->id);
                $rows->push($this->buildSummaryRow(
                    'Coaching',
                    $c->coaching_name,
                    $url,
                    null,
                    'Coaching',
                    $c->id,
                    '/coaching/' . ($c->slug ?: $c->id),
                    $ov,
                    SeoService::forCoachingDetail($c)
                ));
            }
        }

        foreach (Tutor::select('id', 'full_name', 'slug', 'subject', 'location', 'location_area', 'teaching_mode', 'experience_years', 'hourly_rate', 'bio', 'image')->latest()->get() as $tutor) {
            $ov = $byEntity->get('Tutor:' . $tutor->id);
            $rows->push($this->buildSummaryRow(
                'Tutor',
                $tutor->full_name,
                url('/tutor/' . $tutor->public_slug),
                null,
                'Tutor',
                $tutor->id,
                '/tutor/' . $tutor->public_slug,
                $ov,
                SeoService::forTutorDetail($tutor)
            ));
        }

        foreach (Blog::select('id', 'title', 'slug', 'short_description', 'meta_title', 'meta_description', 'meta_keywords', 'featured_image', 'author_name', 'published_at', 'updated_at', 'created_at')->where('status', 'published')->latest()->get() as $blog) {
            $ov = $byEntity->get('Blog:' . $blog->id);
            $rows->push($this->buildSummaryRow(
                'Blog',
                $blog->title,
                route('blogs.show', $blog->slug),
                null,
                'Blog',
                $blog->id,
                '/blog/' . $blog->slug,
                $ov,
                SeoService::forBlogDetail($blog)
            ));
        }

        foreach (State::select('id', 'name')->has('libraries')->orderBy('name')->get() as $state) {
            $ov = $byEntity->get('State:' . $state->id);
            $slug = Str::slug($state->name);
            $rows->push($this->buildSummaryRow(
                'State',
                'Libraries in ' . $state->name,
                route('libraries.state', $slug),
                null,
                'State',
                $state->id,
                "/libraries/state/{$slug}",
                $ov,
                SeoService::forStateLibraries($state, collect(), collect())
            ));
        }

        foreach (District::with('state:id,name')->select('id', 'name', 'state_id')->has('libraries')->orderBy('name')->get() as $district) {
            $ov = $byEntity->get('District:' . $district->id);
            $slug = Str::slug($district->name);
            $rows->push($this->buildSummaryRow(
                'District',
                'Libraries in ' . $district->name,
                route('libraries.district', $slug),
                null,
                'District',
                $district->id,
                "/libraries/district/{$slug}",
                $ov,
                SeoService::forDistrictLibraries($district, $district->state, collect())
            ));
        }

        // Custom standalone route overrides
        foreach ($overrides->filter(fn ($item) => !$item->page_key && !$item->entity_type && $item->route_path) as $custom) {
            $rows->push([
                'type' => 'Custom',
                'label' => $custom->route_path,
                'url' => url($custom->route_path),
                'page_key' => null,
                'entity_type' => null,
                'entity_id' => null,
                'route_path' => $custom->route_path,
                'override_id' => $custom->id,
                'title' => $custom->seo_title ?: '',
                'description' => $custom->meta_description ?: '',
                'focus_keyword' => $custom->focus_keyword ?: '',
                'schema_type' => $custom->schema_type ?: 'WebPage',
                'meta_robots' => $custom->meta_robots ?: 'index, follow',
                'is_customized' => true,
            ]);
        }

        $stats = [
            'total' => $rows->count(),
            'customized' => $rows->where('is_customized', true)->count(),
            'optimal_titles' => $rows->filter(fn ($r) => mb_strlen($r['title']) >= 45 && mb_strlen($r['title']) <= 65)->count(),
        ];

        if ($request->filled('type')) {
            $type = $request->type;
            $rows = $rows->filter(fn ($r) => $r['type'] === $type);
        }

        if ($request->filled('search')) {
            $q = mb_strtolower(trim($request->search));
            $rows = $rows->filter(function ($r) use ($q) {
                return str_contains(mb_strtolower($r['label']), $q)
                    || str_contains(mb_strtolower($r['title']), $q)
                    || str_contains(mb_strtolower($r['focus_keyword']), $q)
                    || str_contains(mb_strtolower((string) $r['route_path']), $q);
            });
        }

        $perPage = 20;
        $page = max(1, (int) $request->input('page', 1));
        $items = $rows->values();
        $paginated = new LengthAwarePaginator(
            $items->forPage($page, $perPage)->values(),
            $items->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.seo_pages.index', compact('paginated', 'stats'));
    }

    /**
     * Open create form for a custom path SEO override.
     */
    public function create()
    {
        $seoPage = new SeoPage(['meta_robots' => 'index, follow', 'schema_type' => 'WebPage']);
        $pageLabel = 'Custom Page SEO';

        return view('admin.seo_pages.form', compact('seoPage', 'pageLabel'));
    }

    /**
     * Open unified manage/edit screen for any core page or entity, pre-filled with fallback data if uncustomized.
     */
    public function manage(Request $request)
    {
        $pageKey = $request->query('page_key');
        $entityType = $request->query('entity_type');
        $entityId = $request->query('entity_id');
        $routePath = $request->query('route_path');

        $existing = SeoService::findOverride($pageKey, $entityType, $entityId, $routePath);
        if ($existing) {
            return redirect()->route('seo-pages.edit', $existing->id);
        }

        $fallback = $this->resolveEntityOrCoreFallback($pageKey, $entityType, $entityId);

        $seoPage = new SeoPage([
            'page_key' => $pageKey,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'route_path' => $routePath,
            'seo_title' => $fallback['title'] ?? '',
            'meta_description' => $fallback['description'] ?? '',
            'focus_keyword' => $fallback['focus_keyword'] ?? '',
            'secondary_keywords' => $fallback['secondary_keywords'] ?? '',
            'long_tail_keywords' => $fallback['long_tail_keywords'] ?? '',
            'seo_heading' => $fallback['h1'] ?? '',
            'canonical_url' => $fallback['canonical'] ?? '',
            'meta_robots' => $fallback['meta_robots'] ?? 'index, follow',
            'og_title' => $fallback['og_title'] ?? '',
            'og_description' => $fallback['og_description'] ?? '',
            'og_image' => $fallback['og_image'] ?? '',
            'schema_type' => $fallback['schema_type'] ?? 'WebPage',
        ]);

        $pageLabel = $fallback['h1'] ?? ($routePath ?: ($pageKey ?: 'SEO Entry'));

        return view('admin.seo_pages.form', compact('seoPage', 'pageLabel'));
    }

    /**
     * Store a new SeoPage override.
     */
    public function store(Request $request)
    {
        $data = $this->validateAndPrepare($request);

        // Update in place if matching key/entity already exists
        $existing = SeoService::findOverride(
            $data['page_key'] ?? null,
            $data['entity_type'] ?? null,
            $data['entity_id'] ?? null,
            null
        );

        if ($existing) {
            $existing->update($data);
            return redirect()->route('seo-pages.index')->with('success', 'SEO settings updated successfully.');
        }

        SeoPage::create($data);

        return redirect()->route('seo-pages.index')->with('success', 'SEO settings saved successfully.');
    }

    /**
     * Edit an existing SeoPage entry.
     */
    public function edit($id)
    {
        $seoPage = SeoPage::findOrFail($id);
        $pageLabel = $seoPage->seo_heading ?: ($seoPage->page_key ?: ($seoPage->route_path ?: ($seoPage->entity_type . ' #' . $seoPage->entity_id)));

        return view('admin.seo_pages.form', compact('seoPage', 'pageLabel'));
    }

    /**
     * Update an existing SeoPage entry.
     */
    public function update(Request $request, $id)
    {
        $seoPage = SeoPage::findOrFail($id);
        $data = $this->validateAndPrepare($request, $seoPage);
        $seoPage->update($data);

        return redirect()->route('seo-pages.index')->with('success', 'SEO settings updated successfully.');
    }

    /**
     * Delete a custom SeoPage override (restores smart dynamic fallback).
     */
    public function destroy($id)
    {
        $seoPage = SeoPage::findOrFail($id);
        $seoPage->delete();

        return redirect()->route('seo-pages.index')->with('success', 'Custom SEO override removed; dynamic fallback is now active.');
    }

    /**
     * Live Technical & On-Page SEO Audit dashboard.
     */
    public function audit()
    {
        $issues = [];
        $checkedPages = [];

        $check = function (string $label, string $url, array $seo) use (&$issues, &$checkedPages) {
            $titleLen = mb_strlen($seo['title'] ?? '');
            $descLen = mb_strlen($seo['description'] ?? '');
            $pageIssues = [];

            if ($titleLen === 0) {
                $pageIssues[] = 'Missing SEO Title';
            } elseif ($titleLen < 35 || $titleLen > 65) {
                $pageIssues[] = "Title length ({$titleLen} chars) outside 35–65 range";
            }

            if ($descLen === 0) {
                $pageIssues[] = 'Missing Meta Description';
            } elseif ($descLen < 100 || $descLen > 165) {
                $pageIssues[] = "Description length ({$descLen} chars) outside 100–165 range";
            }

            if (empty($seo['focus_keyword'])) {
                $pageIssues[] = 'Missing Focus Keyword';
            }
            if (empty($seo['canonical'])) {
                $pageIssues[] = 'Missing Canonical URL';
            }
            if (empty($seo['h1'])) {
                $pageIssues[] = 'Missing H1 Heading';
            }
            if (empty($seo['schemas'])) {
                $pageIssues[] = 'Missing Structured Data Schema';
            }

            $checkedPages[] = [
                'label' => $label,
                'url' => $url,
                'title' => $seo['title'] ?? '',
                'description' => $seo['description'] ?? '',
                'focus_keyword' => $seo['focus_keyword'] ?? '',
                'title_len' => $titleLen,
                'desc_len' => $descLen,
                'status' => empty($pageIssues) ? 'Pass' : 'Warning',
                'issues' => $pageIssues,
            ];

            foreach ($pageIssues as $msg) {
                $issues[] = ['page' => $label, 'url' => $url, 'message' => $msg];
            }
        };

        foreach ($this->corePageDefinitions() as $def) {
            $check($def['label'], $def['url'], $this->resolveCoreFallback($def['page_key']));
        }
        foreach (Library::with(['state:id,name', 'district:id,name'])->latest()->take(15)->get() as $lib) {
            $check('Library: ' . $lib->name, route('library.details', $lib->slug ?: $lib->id), SeoService::forLibraryDetail($lib));
        }
        foreach (Tutor::latest()->take(15)->get() as $tutor) {
            $check('Tutor: ' . $tutor->full_name, url('/tutor/' . $tutor->public_slug), SeoService::forTutorDetail($tutor));
        }
        if (Schema::hasTable('coachings')) {
            foreach (Coaching::where('status', 1)->withinDateRange()->latest()->take(15)->get() as $c) {
                $url = $c->slug === 'the-movement' ? route('the-movement') : route('coaching.show', $c->slug ?: $c->id);
                $check('Coaching: ' . $c->coaching_name, $url, SeoService::forCoachingDetail($c));
            }
        }
        foreach (Blog::where('status', 'published')->latest()->take(15)->get() as $blog) {
            $check('Blog: ' . $blog->title, route('blogs.show', $blog->slug), SeoService::forBlogDetail($blog));
        }

        // Duplicate Title / Description check across audited pages
        $titleCounts = collect($checkedPages)->countBy('title')->filter(fn ($c) => $c > 1);
        $descCounts = collect($checkedPages)->countBy('description')->filter(fn ($c) => $c > 1);

        $summary = [
            'total' => count($checkedPages),
            'passed' => collect($checkedPages)->where('status', 'Pass')->count(),
            'warnings' => collect($checkedPages)->where('status', 'Warning')->count(),
            'duplicate_titles' => $titleCounts->count(),
            'duplicate_descriptions' => $descCounts->count(),
        ];

        return view('admin.seo_pages.audit', compact('checkedPages', 'issues', 'summary', 'titleCounts', 'descCounts'));
    }

    /**
     * Validate request input and handle optional OG image upload cleanly.
     */
    protected function validateAndPrepare(Request $request, ?SeoPage $existing = null): array
    {
        $validated = $request->validate([
            'page_key' => 'nullable|string|max:120',
            'entity_type' => 'nullable|string|max:60',
            'entity_id' => 'nullable|integer',
            'route_path' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|string',
            'long_tail_keywords' => 'nullable|string',
            'seo_heading' => 'nullable|string|max:255',
            'seo_content' => 'nullable|string',
            'meta_robots' => 'required|string|max:60',
            'canonical_url' => 'nullable|string|max:255',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:255',
            'og_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'schema_type' => 'nullable|string|max:60',
        ]);

        if (!empty($validated['route_path'])) {
            $validated['route_path'] = '/' . ltrim(trim($validated['route_path']), '/');
        }

        if ($request->hasFile('og_image_file')) {
            $file = $request->file('og_image_file');
            $filename = time() . '_seo_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $dest = public_path('uploads/seo');
            if (!file_exists($dest)) {
                mkdir($dest, 0777, true);
            }
            $file->move($dest, $filename);

            if ($existing && $existing->og_image && !str_starts_with($existing->og_image, 'http') && file_exists(public_path($existing->og_image))) {
                @unlink(public_path($existing->og_image));
            }
            $validated['og_image'] = 'uploads/seo/' . $filename;
        }

        unset($validated['og_image_file']);

        return $validated;
    }

    /**
     * Build a summary row for the admin index table.
     */
    protected function buildSummaryRow(string $type, string $label, string $url, ?string $pageKey, ?string $entityType, $entityId, ?string $routePath, ?SeoPage $override, array $resolved): array
    {
        return [
            'type' => $type,
            'label' => $label,
            'url' => $url,
            'page_key' => $pageKey,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'route_path' => $routePath,
            'override_id' => $override?->id,
            'title' => $resolved['title'] ?? '',
            'description' => $resolved['description'] ?? '',
            'focus_keyword' => $resolved['focus_keyword'] ?? '',
            'schema_type' => $resolved['schema_type'] ?? 'WebPage',
            'meta_robots' => $resolved['meta_robots'] ?? 'index, follow',
            'is_customized' => $override !== null,
        ];
    }

    /**
     * Resolve fallback SEO metadata for core pages.
     */
    protected function resolveCoreFallback(string $pageKey): array
    {
        return match ($pageKey) {
            'home' => SeoService::forHome(Library::count(), Tutor::count()),
            'libraries.index' => SeoService::forAllLibraries(Library::count()),
            'tutors.index' => SeoService::forAllTutors(Tutor::select('id', 'subject', 'location')->latest()->take(20)->get()),
            'coachings.index' => SeoService::forCoachingListing(Schema::hasTable('coachings') ? Coaching::where('status', 1)->get() : collect()),
            'blogs.index' => SeoService::forBlogListing(Blog::select('id', 'title')->where('status', 'published')->latest()->take(5)->get()),
            'about' => SeoService::forStaticPage('about', [
                'title' => 'About Us | FindStudyRoom - Study Libraries & Tutors',
                'description' => 'Learn how FindStudyRoom connects learners across India with verified study libraries, reading rooms, personal tutors, and coaching academies.',
                'focus_keyword' => 'about FindStudyRoom',
                'canonical' => route('about'),
                'h1' => 'Helping students find the right tutors and study spaces',
                'schemas' => [SeoService::organizationSchema()],
            ], '/about'),
            'faq' => SeoService::forStaticPage('faq', [
                'title' => 'Frequently Asked Questions | FindStudyRoom Help',
                'description' => 'Get clear answers to common questions about booking study libraries, reading room amenities, home tutors, and institute listings on FindStudyRoom.',
                'focus_keyword' => 'FindStudyRoom FAQ',
                'canonical' => route('faq'),
                'h1' => 'Frequently asked questions',
                'schemas' => [SeoService::organizationSchema()],
            ], '/faq'),
            'contact' => SeoService::forStaticPage('contact', [
                'title' => 'Contact FindStudyRoom | Support & Listing Help',
                'description' => 'Contact FindStudyRoom support for help with library seat bookings, tutor inquiries, or listing your study library or coaching institute.',
                'focus_keyword' => 'contact FindStudyRoom',
                'canonical' => route('contact.us'),
                'h1' => "We're here to help you succeed",
                'schemas' => [SeoService::organizationSchema()],
            ], '/contact-us'),
            'privacy' => SeoService::forStaticPage('privacy', [
                'title' => 'Privacy Policy | FindStudyRoom Data Protection',
                'description' => 'Read the FindStudyRoom Privacy Policy to understand how we protect student, library partner, tutor, and coaching institute information.',
                'focus_keyword' => 'FindStudyRoom privacy policy',
                'canonical' => route('privacy.policy'),
                'h1' => 'Your privacy is safe with us',
                'schemas' => [SeoService::organizationSchema()],
            ], '/privacy-policy'),
            'offer' => SeoService::forStaticPage('offer', [
                'title' => 'List Your Study Library on FindStudyRoom | Partner Offer',
                'description' => 'List your study library or reading room on FindStudyRoom to reach thousands of serious students looking for silent desks and AC study halls.',
                'focus_keyword' => 'list study library FindStudyRoom',
                'canonical' => route('offer'),
                'h1' => 'Grow Your Study Library Admissions With FindStudyRoom',
                'schemas' => [SeoService::organizationSchema()],
            ], '/offer'),
            default => [],
        };
    }

    /**
     * Resolve fallback SEO for a specific entity or core key when initializing an admin edit screen.
     */
    protected function resolveEntityOrCoreFallback(?string $pageKey, ?string $entityType, $entityId): array
    {
        if ($pageKey) {
            return $this->resolveCoreFallback($pageKey);
        }

        if ($entityType === 'Library' && $entityId && ($lib = Library::with(['state', 'district'])->find($entityId))) {
            return SeoService::forLibraryDetail($lib);
        }
        if ($entityType === 'Coaching' && $entityId && ($c = Coaching::find($entityId))) {
            return SeoService::forCoachingDetail($c);
        }
        if ($entityType === 'Tutor' && $entityId && ($t = Tutor::find($entityId))) {
            return SeoService::forTutorDetail($t);
        }
        if ($entityType === 'Blog' && $entityId && ($b = Blog::find($entityId))) {
            return SeoService::forBlogDetail($b);
        }
        if ($entityType === 'State' && $entityId && ($st = State::find($entityId))) {
            return SeoService::forStateLibraries($st, collect(), collect());
        }
        if ($entityType === 'District' && $entityId && ($dt = District::with('state')->find($entityId))) {
            return SeoService::forDistrictLibraries($dt, $dt->state, collect());
        }

        return [];
    }
}
