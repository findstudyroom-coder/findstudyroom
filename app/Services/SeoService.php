<?php

namespace App\Services;

use App\Models\SeoPage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * In-request cache of seo_pages lookups.
     */
    protected static array $lookupCache = [];

    /**
     * Cached table existence check.
     */
    protected static ?bool $tableExists = null;

    /**
     * Check once per request whether seo_pages table exists.
     */
    public static function hasTable(): bool
    {
        if (static::$tableExists !== null) {
            return static::$tableExists;
        }

        try {
            static::$tableExists = Schema::hasTable('seo_pages');
        } catch (\Throwable $e) {
            static::$tableExists = false;
        }

        return static::$tableExists;
    }

    /**
     * Look up a saved SeoPage record by key, entity, or request path.
     */
    public static function findOverride(?string $pageKey = null, ?string $entityType = null, $entityId = null, ?string $routePath = null): ?SeoPage
    {
        if (!static::hasTable()) {
            return null;
        }

        $cacheKey = implode('|', [(string) $pageKey, (string) $entityType, (string) $entityId, (string) $routePath]);
        if (array_key_exists($cacheKey, static::$lookupCache)) {
            return static::$lookupCache[$cacheKey];
        }

        $record = null;
        if ($entityType && $entityId) {
            $record = SeoPage::where('entity_type', $entityType)
                ->where('entity_id', $entityId)
                ->first();
        }

        if (!$record && $pageKey) {
            $record = SeoPage::where('page_key', $pageKey)->first();
        }

        if (!$record && $routePath) {
            $normalized = '/' . ltrim($routePath, '/');
            $record = SeoPage::where('route_path', $normalized)->first();
        }

        return static::$lookupCache[$cacheKey] = $record;
    }

    /**
     * Fit an SEO title gracefully toward 50-60 characters without cutting mid-word.
     */
    public static function fitTitle(string $title, int $max = 60): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($title)));

        // If title is short and lacks brand suffix, add it cleanly within 60 chars
        if (mb_strlen($clean) > 0 && mb_strlen($clean) <= 44 && !str_contains(mb_strtolower($clean), 'findstudyroom')) {
            $withBrand = $clean . ' | FindStudyRoom';
            if (mb_strlen($withBrand) <= $max) {
                return $withBrand;
            }
        }

        if (mb_strlen($clean) <= $max) {
            return $clean;
        }

        // Remove trailing brand separator if stripping it lands inside ideal window
        if (str_contains($clean, ' | ')) {
            $withoutBrand = trim(explode(' | ', $clean)[0]);
            if (mb_strlen($withoutBrand) >= 42 && mb_strlen($withoutBrand) <= $max) {
                return $withoutBrand;
            }
        }

        $cut = mb_substr($clean, 0, $max);
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > 36) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut, " ,-:|");
    }

    /**
     * Fit a meta description cleanly to 140-160 characters without breaking words.
     */
    public static function fitDescription(string $description, int $max = 160): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags($description)));
        if (mb_strlen($clean) <= $max) {
            return $clean;
        }

        $cut = mb_substr($clean, 0, $max - 1);
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > 100) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut, " ,;:-") . '.';
    }

    /**
     * Combine keywords safely, deduplicating phrases.
     */
    public static function mergeKeywords(?string ...$groups): string
    {
        $items = [];
        foreach ($groups as $group) {
            if (!$group) {
                continue;
            }
            foreach (explode(',', $group) as $part) {
                $trimmed = trim($part);
                if ($trimmed !== '' && !in_array(mb_strtolower($trimmed), array_map('mb_strtolower', $items), true)) {
                    $items[] = $trimmed;
                }
            }
        }

        return implode(', ', $items);
    }

    /**
     * Build pagination rel=prev/next links for LengthAwarePaginator or Paginator.
     */
    public static function paginationLinks($paginator): array
    {
        if (!$paginator || !method_exists($paginator, 'currentPage')) {
            return ['prev_url' => null, 'next_url' => null];
        }

        $prev = $paginator->previousPageUrl();
        $next = method_exists($paginator, 'nextPageUrl') ? $paginator->nextPageUrl() : null;

        return [
            'prev_url' => $prev ?: null,
            'next_url' => $next ?: null,
        ];
    }

    /**
     * Merge admin SeoPage override with dynamically built page defaults.
     */
    public static function resolve(?string $pageKey, ?string $entityType, $entityId, array $defaults, ?string $routePath = null): array
    {
        $override = static::findOverride($pageKey, $entityType, $entityId, $routePath);

        $title = static::fitTitle($override?->seo_title ?: ($defaults['title'] ?? 'FindStudyRoom'));
        $description = static::fitDescription($override?->meta_description ?: ($defaults['description'] ?? 'Discover verified study libraries, reading rooms, tutors, and coaching institutes across India on FindStudyRoom.'));
        $focus = trim((string) ($override?->focus_keyword ?: ($defaults['focus_keyword'] ?? '')));
        $secondary = trim((string) ($override?->secondary_keywords ?: ($defaults['secondary_keywords'] ?? '')));
        $longTail = trim((string) ($override?->long_tail_keywords ?: ($defaults['long_tail_keywords'] ?? '')));
        $keywords = static::mergeKeywords($focus, $secondary, $longTail);

        $canonical = trim((string) ($override?->canonical_url ?: ($defaults['canonical'] ?? url()->current())));
        $robots = trim((string) ($override?->meta_robots ?: ($defaults['meta_robots'] ?? 'index, follow')));
        $ogTitle = trim((string) ($override?->og_title ?: $title));
        $ogDesc = trim((string) ($override?->og_description ?: $description));
        $ogImage = $override?->resolved_og_image ?: ($defaults['og_image'] ?? asset('public/uploads/logo.svg'));
        $schemaType = trim((string) ($override?->schema_type ?: ($defaults['schema_type'] ?? 'WebPage')));

        $faqs = $defaults['faqs'] ?? [];
        if ($override && is_array($override->faq_items) && count($override->faq_items) > 0) {
            $faqs = array_values(array_filter($override->faq_items, fn ($f) => !empty($f['question']) && !empty($f['answer'])));
        }

        $schemas = $defaults['schemas'] ?? [];
        if (!empty($faqs) && !collect($schemas)->contains(fn ($s) => ($s['@type'] ?? '') === 'FAQPage')) {
            $schemas[] = static::faqSchema($faqs);
        }

        return [
            'page_key' => $pageKey,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'override_id' => $override?->id,
            'title' => $title,
            'description' => $description,
            'focus_keyword' => $focus,
            'secondary_keywords' => $secondary,
            'long_tail_keywords' => $longTail,
            'keywords' => $keywords,
            'canonical' => $canonical,
            'meta_robots' => $robots,
            'og_title' => $ogTitle,
            'og_description' => $ogDesc,
            'og_image' => $ogImage,
            'og_type' => $defaults['og_type'] ?? 'website',
            'schema_type' => $schemaType,
            'h1' => trim((string) ($override?->seo_heading ?: ($defaults['h1'] ?? $title))),
            'intro' => $defaults['intro'] ?? '',
            'content_blocks' => $defaults['content_blocks'] ?? [],
            'custom_content' => $override?->seo_content ?: null,
            'faqs' => $faqs,
            'internal_links' => $defaults['internal_links'] ?? [],
            'schemas' => $schemas,
            'prev_url' => $defaults['prev_url'] ?? null,
            'next_url' => $defaults['next_url'] ?? null,
        ];
    }

    /**
     * Build standard Organization JSON-LD node.
     */
    public static function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'FindStudyRoom',
            'url' => url('/'),
            'logo' => asset('public/uploads/logo.svg'),
            'email' => 'findstudyroom@gmail.com',
            'telephone' => '+91-8386992953',
            'sameAs' => [
                'https://www.instagram.com/findstudyroom/',
            ],
        ];
    }

    /**
     * Build BreadcrumbList JSON-LD schema from [ ['name' => ..., 'url' => ...], ... ].
     */
    public static function breadcrumbSchema(array $items): array
    {
        $list = [];
        foreach (array_values($items) as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $list,
        ];
    }

    /**
     * Build FAQPage JSON-LD schema strictly for visible Q&A items.
     */
    public static function faqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            $q = trim((string) ($faq['question'] ?? ''));
            $a = trim((string) ($faq['answer'] ?? ''));
            if ($q !== '' && $a !== '') {
                $entities[] = [
                    '@type' => 'Question',
                    'name' => $q,
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags($a),
                    ],
                ];
            }
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * Homepage SEO metadata, structured data, rich guide content & FAQs.
     */
    public static function forHome(int $librariesCount, int $tutorsCount, $topStates = null): array
    {
        $stateNames = $topStates ? $topStates->pluck('name')->take(5)->implode(', ') : 'Rajasthan, Delhi NCR, Uttar Pradesh, Maharashtra';

        $faqs = [
            [
                'question' => 'How can I find study libraries near me on FindStudyRoom?',
                'answer' => 'Use the homepage search filter by city, district, library type, or monthly budget to compare reading rooms, check seating availability, amenities like AC and Wi-Fi, and connect directly with verified spaces.',
            ],
            [
                'question' => 'What facilities do study rooms and reading rooms listed on FindStudyRoom offer?',
                'answer' => 'Listed study libraries commonly feature silent air-conditioned reading halls, high-speed Wi-Fi, power outlets at desks, ergonomic seating, CCTV security, drinking water, and flexible morning, evening, or full-day shifts.',
            ],
            [
                'question' => 'Can I also find personal home tutors and coaching institutes on FindStudyRoom?',
                'answer' => 'Yes. Alongside study libraries, FindStudyRoom connects learners with verified home and online tutors for board exams, JEE, NEET, and competitive coaching institutes and sports or hobby academies.',
            ],
        ];

        $contentBlocks = [
            [
                'heading' => 'Find Silent Study Libraries & Reading Rooms Near You',
                'text' => 'Focused preparation requires a distraction-free workspace. FindStudyRoom makes it effortless to discover verified reading rooms and private study libraries across major Indian cities including ' . $stateNames . '. Whether you are preparing for UPSC Civil Services, RPSC, SSC, Banking, NEET, JEE, or CA examinations, you can compare study halls by monthly seat fees, shift timings, high-speed Wi-Fi, air conditioning, locker availability, and transparent location details before booking a visit.',
            ],
            [
                'heading' => 'Compare Local Home Tutors & Competitive Coaching Centers',
                'text' => 'Beyond quiet seating, students often need structured academic guidance. Our directory lets learners explore experienced 1-on-1 home tutors and online mentors across school boards and entrance examinations, as well as regional coaching institutes and martial arts or wellness academies. Filter options by city, area, and fees help students and parents make informed choices without middleman confusion.',
            ],
            [
                'heading' => 'Why Aspirants Choose Verified Study Spaces Across India',
                'text' => 'Studying from home frequently brings interruptions, inconsistent power, or poor posture support. Dedicated study libraries solve these challenges with ergonomic desks, calm peer motivation, individual desk lighting, and flexible shift plans designed for morning, afternoon, evening, or extended hours. List your space or browse verified listings today to build a consistent daily study routine.',
            ],
        ];

        $internalLinks = [
            ['label' => 'Explore All Study Libraries', 'url' => route('libraries.all')],
            ['label' => 'Find Home & Online Tutors', 'url' => route('tutors.all')],
            ['label' => 'Coaching & Hobby Academies', 'url' => route('sports-hobby')],
            ['label' => 'Read Study Tips & Blogs', 'url' => route('blogs.index')],
        ];
        if ($topStates) {
            foreach ($topStates->take(4) as $st) {
                $internalLinks[] = [
                    'label' => 'Libraries in ' . $st->name,
                    'url' => route('libraries.state', Str::slug($st->name)),
                ];
            }
        }

        $websiteSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => 'FindStudyRoom',
            'url' => url('/'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/search') . '?search={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];

        return static::resolve('home', null, null, [
            'title' => 'Find Study Libraries, Reading Rooms & Tutors Near You',
            'description' => 'Find best study libraries in India, silent AC reading rooms near you, verified home tutors, and coaching institutes. Compare fees, amenities, and book a visit.',
            'focus_keyword' => 'find libraries near you',
            'secondary_keywords' => 'best study libraries in India, find reading rooms near you, study room membership',
            'long_tail_keywords' => 'silent AC study library near me, affordable study room for UPSC and NEET preparation, verified home tutors near me',
            'canonical' => url('/'),
            'schema_type' => 'WebSite',
            'h1' => 'Find Best Study Libraries, Reading Rooms & Tutors Near You',
            'intro' => 'Compare verified study spaces, peaceful reading halls, 1-on-1 tutors, and coaching academies across India.',
            'content_blocks' => $contentBlocks,
            'faqs' => $faqs,
            'internal_links' => $internalLinks,
            'schemas' => [$websiteSchema, static::organizationSchema()],
        ], '/');
    }

    /**
     * All Libraries Listing Page SEO.
     */
    public static function forAllLibraries(int $librariesCount, $states = null): array
    {
        $topStateLinks = [];
        if ($states) {
            foreach ($states->sortByDesc('libraries_count')->take(6) as $st) {
                $topStateLinks[] = [
                    'label' => 'Libraries in ' . $st->name,
                    'url' => route('libraries.state', Str::slug($st->name)),
                ];
            }
        }

        return static::resolve('libraries.index', null, null, [
            'title' => 'Best Study Libraries in India | Reading Rooms & Fees',
            'description' => "Browse {$librariesCount}+ verified study libraries and silent reading rooms across India. Compare monthly fees, AC, Wi-Fi, seating shifts, and book your study seat.",
            'focus_keyword' => 'best study libraries in India',
            'secondary_keywords' => 'study rooms near me, reading rooms in India, library membership fees',
            'long_tail_keywords' => 'quiet study library for competitive exam preparation, self study centre with Wi-Fi and AC',
            'canonical' => route('libraries.all'),
            'schema_type' => 'CollectionPage',
            'h1' => 'Best Study Libraries & Reading Rooms Across India',
            'intro' => 'Explore state-wise and city-wise reading halls equipped for long, focused study sessions.',
            'content_blocks' => [
                [
                    'heading' => 'Browse Verified Study Rooms by State and District',
                    'text' => 'Finding the right self-study library starts with selecting your state and district. FindStudyRoom brings together reading rooms tailored for UPSC, SSC, State PCS, Judiciary, CA, NEET, and JEE aspirants. Each listing shows verified address details, shift pricing, facilities, and direct booking inquiry so you can compare options near your residence or coaching centre.',
                ],
                [
                    'heading' => 'Key Features to Check Before Joining a Reading Room',
                    'text' => 'Before finalizing a monthly study desk, verify desk spacing, reliable fiber Wi-Fi, temperature control, noise isolation, clean drinking water, locker storage, and flexible shift availability. Many libraries listed on FindStudyRoom also support free trial visits so you can experience the study environment in person.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'What is the average monthly fee for a study library in India?',
                    'answer' => 'Depending on city, air conditioning, and shift duration (half-day, full-day, or extended hours), monthly study library memberships generally range from affordable shared desks to dedicated reserved cabins.',
                ],
                [
                    'question' => 'Can I browse libraries filtered by my city or state?',
                    'answer' => 'Yes, select any state card above or use the search page to narrow listings down to your exact district and locality.',
                ],
            ],
            'internal_links' => array_merge($topStateLinks, [
                ['label' => 'Find Home & Online Tutors', 'url' => route('tutors.all')],
                ['label' => 'Browse Coaching Academies', 'url' => route('sports-hobby')],
            ]),
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => 'All Study Libraries in India',
                    'url' => route('libraries.all'),
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'All Libraries', 'url' => route('libraries.all')],
                ]),
            ],
        ], '/all-libraries');
    }

    /**
     * State Library Listing Page SEO.
     */
    public static function forStateLibraries($state, $libraries, $districts): array
    {
        $stateName = $state->name;
        $stateSlug = Str::slug($stateName);
        $canonical = route('libraries.state', $stateSlug);
        $libCount = method_exists($libraries, 'total') ? $libraries->total() : $libraries->count();
        $districtSample = $districts->take(5)->pluck('name')->implode(', ');

        $districtLinks = [];
        foreach ($districts->sortByDesc('libraries_count')->take(8) as $d) {
            $districtLinks[] = [
                'label' => 'Libraries in ' . $d->name,
                'url' => route('libraries.district', Str::slug($d->name)),
            ];
        }

        return static::resolve(null, 'State', $state->id, [
            'title' => "Best Study Libraries in {$stateName} | Reading Rooms",
            'description' => "Explore {$libCount} study libraries and reading rooms in {$stateName}" . ($districtSample ? " across {$districtSample}" : '') . ". Check fees, Wi-Fi, AC cabins, and timings.",
            'focus_keyword' => "libraries in {$stateName}",
            'secondary_keywords' => "best libraries in {$stateName}, reading rooms in {$stateName}, study rooms in {$stateName}",
            'long_tail_keywords' => "silent AC study libraries in {$stateName}, competitive exam reading halls in {$stateName}",
            'canonical' => $canonical,
            'schema_type' => 'CollectionPage',
            'h1' => "Best Study Libraries & Reading Rooms in {$stateName}",
            'intro' => "Explore {$libCount} study libraries and reading rooms across {$stateName}" . ($districtSample ? " including {$districtSample}" : '') . '.',
            'content_blocks' => [
                [
                    'heading' => "Study Rooms & Reading Libraries Across {$stateName}",
                    'text' => "Students preparing for competitive exams and university tests across {$stateName} rely on structured reading rooms for uninterrupted daily focus. FindStudyRoom currently showcases " . ($libCount > 0 ? "{$libCount} listed study spaces" : "verified study spaces") . " in {$stateName}" . ($districtSample ? ", spanning key educational hubs including {$districtSample}" : '') . ". Compare shift options, desk amenities, and transparent monthly fee plans in one place.",
                ],
                [
                    'heading' => "District-Wise Library Discovery in {$stateName}",
                    'text' => "Every city and district in {$stateName} offers different neighborhood conveniences—from proximity to coaching corridors and hostels to 24-hour quiet halls or female-friendly study zones. Choose any city in the filter above or click a district link below to inspect real opening hours, street addresses, available amenities, and verified contact details.",
                ],
            ],
            'faqs' => [
                [
                    'question' => "How do I choose the best study library in {$stateName}?",
                    'answer' => "Select your city within {$stateName} from the location filter, compare listed amenities such as AC, high-speed Wi-Fi, seating ergonomics, and shift timings, and contact the library directly to book a seat or trial visit.",
                ],
                [
                    'question' => "Which cities in {$stateName} have listed study libraries?",
                    'answer' => $districtSample
                        ? "You can explore verified study rooms in {$stateName} across major hubs such as {$districtSample} using the city filter on this page."
                        : "Use the city filter above to explore verified reading halls across districts in {$stateName}.",
                ],
                [
                    'question' => "Are full-day and half-day library shifts available in {$stateName}?",
                    'answer' => "Most study rooms across {$stateName} provide flexible morning, afternoon, evening, and full-day membership options tailored to college students and exam aspirants.",
                ],
            ],
            'internal_links' => array_merge($districtLinks, [
                ['label' => 'All Study Libraries in India', 'url' => route('libraries.all')],
                ['label' => 'Find Tutors', 'url' => route('tutors.all')],
            ]),
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => "Study Libraries in {$stateName}",
                    'url' => $canonical,
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Libraries', 'url' => route('libraries.all')],
                    ['name' => $stateName, 'url' => $canonical],
                ]),
            ],
        ], "/libraries/state/{$stateSlug}");
    }

    /**
     * District / City Library Listing Page SEO.
     */
    public static function forDistrictLibraries($district, $state, $libraries, $otherDistricts = null): array
    {
        $city = $district->name;
        $stateName = $state->name ?? 'India';
        $citySlug = Str::slug($city);
        $canonical = route('libraries.district', $citySlug);
        $count = method_exists($libraries, 'total') ? $libraries->total() : $libraries->count();

        $localities = $libraries->pluck('location')->filter()->map(fn ($l) => Str::limit(trim($l), 30))->unique()->take(4)->implode(', ');
        $realFacilities = $libraries->flatMap(fn ($l) => is_array($l->facilities) ? $l->facilities : [])->filter()->unique()->take(6)->implode(', ');

        $links = [
            ['label' => "All Libraries in {$stateName}", 'url' => route('libraries.state', Str::slug($stateName))],
            ['label' => 'All Study Libraries', 'url' => route('libraries.all')],
        ];
        if ($otherDistricts) {
            foreach ($otherDistricts->where('id', '!=', $district->id)->take(5) as $od) {
                $links[] = ['label' => 'Libraries in ' . $od->name, 'url' => route('libraries.district', Str::slug($od->name))];
            }
        }

        return static::resolve(null, 'District', $district->id, [
            'title' => "Best Libraries in {$city}, {$stateName} | Study Rooms",
            'description' => "Discover {$count} study libraries and reading rooms in {$city}, {$stateName}. Compare monthly fees" . ($realFacilities ? ", {$realFacilities}" : '') . ", timings, and contact details.",
            'focus_keyword' => "libraries in {$city}",
            'secondary_keywords' => "best libraries in {$city}, reading rooms in {$city}, study rooms near {$city}",
            'long_tail_keywords' => "best AC study library in {$city} with Wi-Fi, quiet reading hall near " . ($localities ?: $city),
            'canonical' => $canonical,
            'schema_type' => 'CollectionPage',
            'h1' => "Best Study Libraries & Reading Rooms in {$city}",
            'content_blocks' => [
                [
                    'heading' => "Why Join a Dedicated Study Room in {$city}?",
                    'text' => "Preparing for UPSC, State PSC, SSC, Banking, NEET, or JEE in {$city}, {$stateName} becomes significantly easier when you study in a calm, structured reading hall. Instead of dealing with household distractions, students in {$city} can access reserved desks" . ($realFacilities ? " featuring amenities like {$realFacilities}" : '') . ($localities ? " across neighborhoods such as {$localities}" : '') . '.',
                ],
                [
                    'heading' => "Comparing Fees, Shifts & Environment in {$city}",
                    'text' => "Browse individual library profiles in {$city} above to check exact street locations, opening and closing hours, verified photos, and direct contact numbers. Whether you prefer a budget morning slot or full-day seating, FindStudyRoom helps you compare real options in {$city} transparently.",
                ],
            ],
            'faqs' => [
                [
                    'question' => "Where can I find peaceful reading rooms in {$city}?",
                    'answer' => "FindStudyRoom lists {$count} study spaces in {$city}, {$stateName}" . ($localities ? " including areas around {$localities}" : '') . ". Open any listing to view its exact address, timings, and seating environment.",
                ],
                [
                    'question' => "Do libraries in {$city} offer Wi-Fi and air conditioning?",
                    'answer' => $realFacilities ? "Listed libraries in {$city} commonly include facilities such as {$realFacilities}. Check each library detail page for its exact facility checklist." : "Many study rooms in {$city} provide high-speed Wi-Fi, air-conditioned halls, and dedicated power sockets. Check individual listings for exact amenities.",
                ],
            ],
            'internal_links' => $links,
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => "Study Libraries in {$city}, {$stateName}",
                    'url' => $canonical,
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => $stateName, 'url' => route('libraries.state', Str::slug($stateName))],
                    ['name' => $city, 'url' => $canonical],
                ]),
            ],
        ], "/libraries/district/{$citySlug}");
    }

    /**
     * Library Detail Page SEO (LocalBusiness / Library schema with real data only).
     */
    public static function forLibraryDetail($library): array
    {
        $city = $library->district->name ?? $library->state->name ?? 'India';
        $stateName = $library->state->name ?? '';
        $address = trim((string) $library->location);
        $shortLoc = $address ? Str::limit($address, 45) : $city;
        $slug = $library->slug ?? $library->id;
        $canonical = route('library.details', $slug);

        $facilities = is_array($library->facilities) ? array_values(array_filter($library->facilities)) : [];
        $facText = count($facilities) > 0 ? implode(', ', array_slice($facilities, 0, 6)) : null;

        $hoursText = null;
        $schemaHours = null;
        if ($library->open_time && $library->close_time) {
            $openFmt = date('h:i A', strtotime($library->open_time));
            $closeFmt = date('h:i A', strtotime($library->close_time));
            $hoursText = "{$openFmt} to {$closeFmt}";
            $schemaHours = 'Mo-Su ' . date('H:i', strtotime($library->open_time)) . '-' . date('H:i', strtotime($library->close_time));
        }

        $ogImage = !empty($library->images) && is_array($library->images) && count($library->images) > 0
            ? asset('storage/app/public/' . $library->images[0])
            : ImageService::getLibraryImage();

        $rawDesc = $library->descriptions ? strip_tags($library->descriptions) : '';
        $fallbackDesc = "{$library->name} in {$shortLoc}, {$city}" . ($facText ? " offers {$facText}." : '.') . ($hoursText ? " Open {$hoursText}." : '') . ($library->price ? " Plans from ₹{$library->price}." : '') . ' Check seating & contact info.';

        $librarySchema = [
            '@context' => 'https://schema.org',
            '@type' => ['Library', 'LocalBusiness'],
            'name' => $library->name,
            'description' => static::fitDescription($rawDesc ?: $fallbackDesc),
            'image' => $ogImage,
            'url' => $canonical,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $address ?: $city,
                'addressLocality' => $library->district->name ?? '',
                'addressRegion' => $stateName,
                'postalCode' => $library->pincode ?? '',
                'addressCountry' => 'IN',
            ]),
        ];
        if (!empty($library->phone)) {
            $librarySchema['telephone'] = $library->phone;
        }
        if ($library->latitude && $library->longitude) {
            $librarySchema['geo'] = [
                '@type' => 'GeoCoordinates',
                'latitude' => $library->latitude,
                'longitude' => $library->longitude,
            ];
        }
        if ($schemaHours) {
            $librarySchema['openingHours'] = $schemaHours;
        }
        if (!empty($library->price)) {
            $librarySchema['priceRange'] = '₹' . $library->price;
        }

        $breadcrumbs = [
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Libraries', 'url' => route('libraries.all')],
        ];
        if ($library->district) {
            $breadcrumbs[] = ['name' => $library->district->name, 'url' => route('libraries.district', Str::slug($library->district->name))];
        }
        $breadcrumbs[] = ['name' => $library->name, 'url' => $canonical];

        $faqs = [];
        if ($address || $city) {
            $faqs[] = [
                'question' => "Where is {$library->name} located?",
                'answer' => "{$library->name} is located at " . ($address ? "{$address}, {$city}" : $city) . ($library->pincode ? " - {$library->pincode}" : '') . ($stateName ? ", {$stateName}" : '') . '.',
            ];
        }
        if ($hoursText) {
            $faqs[] = [
                'question' => "What are the opening hours of {$library->name}?",
                'answer' => "{$library->name} operates from {$hoursText}. Contact the library directly for holiday schedules or custom shift timings.",
            ];
        }
        if ($facText) {
            $faqs[] = [
                'question' => "What facilities are available at {$library->name}?",
                'answer' => "Available facilities listed for {$library->name} include {$facText}.",
            ];
        }

        $links = [['label' => 'All Libraries', 'url' => route('libraries.all')]];
        if ($library->district) {
            $links[] = ['label' => 'More Libraries in ' . $library->district->name, 'url' => route('libraries.district', Str::slug($library->district->name))];
        }
        if ($library->state) {
            $links[] = ['label' => 'Libraries in ' . $library->state->name, 'url' => route('libraries.state', Str::slug($library->state->name))];
        }

        return static::resolve(null, 'Library', $library->id, [
            'title' => "{$library->name} - Study Library in {$city}",
            'description' => $rawDesc ?: $fallbackDesc,
            'focus_keyword' => "{$library->name} {$city}",
            'secondary_keywords' => "study library in {$city}, reading room {$shortLoc}, {$library->name} fees and timings",
            'long_tail_keywords' => "{$library->name} {$address} contact number, best study room in {$city}" . ($facText ? ", library with {$facText} in {$city}" : ''),
            'canonical' => $canonical,
            'og_image' => $ogImage,
            'schema_type' => 'Library',
            'h1' => $library->name,
            'faqs' => $faqs,
            'internal_links' => $links,
            'schemas' => [$librarySchema, static::breadcrumbSchema($breadcrumbs)],
        ], "/library/{$slug}");
    }

    /**
     * All Tutors Listing Page SEO.
     */
    public static function forAllTutors($tutors): array
    {
        $count = $tutors->count();
        $subjects = $tutors->flatMap(fn ($t) => is_array($t->subject) ? $t->subject : [])->filter()->unique()->take(6)->implode(', ');
        $cities = $tutors->pluck('location')->filter()->unique()->take(5)->implode(', ');

        return static::resolve('tutors.index', null, null, [
            'title' => 'Best Home & Online Tutors Near You | FindStudyRoom',
            'description' => "Browse {$count} verified home tutors and online tutors" . ($subjects ? " for {$subjects}" : '') . ". Compare experience, hourly fees, demo classes, and book personalized 1-on-1 tuition.",
            'focus_keyword' => 'best tutors near me',
            'secondary_keywords' => 'home tutors, online tutors, personal tuition teacher, JEE NEET board exam tutors',
            'long_tail_keywords' => 'best home tutors for class 10 and 12, verified online tutors in India, 1-on-1 private tutor fees',
            'canonical' => route('tutors.all'),
            'schema_type' => 'CollectionPage',
            'h1' => 'Best Verified Home & Online Tutors Near You',
            'content_blocks' => [
                [
                    'heading' => 'Find Experienced Home Tutors & Online Mentors',
                    'text' => 'Personal attention helps students build conceptual clarity faster than crowded batches. FindStudyRoom showcases verified educators' . ($subjects ? " covering {$subjects}" : '') . ($cities ? " across locations including {$cities}" : '') . '. Review tutor qualifications, hourly rates, years of teaching experience, and preferred teaching modes (home visit or online) before requesting a trial class.',
                ],
                [
                    'heading' => 'How 1-on-1 Tutoring Supports Board & Entrance Exam Success',
                    'text' => 'Whether preparing for CBSE/RBSE board exams, foundation olympiads, or JEE and NEET entrance papers, a dedicated home or online tutor adapts lesson pacing to the student\'s exact strengths and weak chapters, provides regular test feedback, and tracks steady improvement throughout the academic year.',
                ],
            ],
            'faqs' => [
                [
                    'question' => 'Can I choose between home tutors and online tutors?',
                    'answer' => 'Yes. Each tutor profile displays their teaching mode—Home Tuition, Online, or Offline—along with subjects, classes covered, and hourly rate.',
                ],
                [
                    'question' => 'How are tutor fees structured on FindStudyRoom?',
                    'answer' => 'Tutor profiles list transparent hourly rates and experience levels so students and parents can compare options within their budget before booking.',
                ],
            ],
            'internal_links' => [
                ['label' => 'Browse Study Libraries', 'url' => route('libraries.all')],
                ['label' => 'Coaching & Hobby Academies', 'url' => route('sports-hobby')],
                ['label' => 'Read Student Study Guides', 'url' => route('blogs.index')],
            ],
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => 'All Verified Tutors on FindStudyRoom',
                    'url' => route('tutors.all'),
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'All Tutors', 'url' => route('tutors.all')],
                ]),
            ],
        ], '/all-tutors');
    }

    /**
     * Tutor Profile Detail Page SEO.
     */
    public static function forTutorDetail($tutor): array
    {
        $slug = $tutor->public_slug;
        $canonical = url('/tutor/' . $slug);
        $subjects = is_array($tutor->subject) ? array_values(array_filter($tutor->subject)) : [];
        $subText = count($subjects) > 0 ? implode(', ', array_slice($subjects, 0, 4)) : 'Academic Subjects';
        $city = trim((string) ($tutor->location ?: $tutor->location_area ?: 'India'));
        $mode = trim((string) ($tutor->teaching_mode ?: 'Home & Online'));
        $ogImage = $tutor->image ? asset('public/uploads/tutors/' . $tutor->image) : ImageService::getTutorImage();

        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => $tutor->full_name,
            'description' => static::fitDescription($tutor->bio ?: "{$tutor->full_name} offers {$mode} tuition in {$subText} ({$city})."),
            'jobTitle' => 'Private Tutor',
            'image' => $ogImage,
            'url' => $canonical,
            'knowsAbout' => $subjects,
        ];

        $fallbackDesc = "{$tutor->full_name} is a verified {$mode} tutor in {$city} teaching {$subText}."
            . ($tutor->experience_years ? " {$tutor->experience_years}+ years of experience." : ' Personalized 1-on-1 guidance.')
            . ($tutor->hourly_rate ? " Tuition fee ₹{$tutor->hourly_rate}/hr." : ' Book a demo class today.');
        $rawBio = trim(strip_tags((string) $tutor->bio));
        $finalDesc = mb_strlen($rawBio) >= 90 ? $rawBio : trim(($rawBio ? $rawBio . ' — ' : '') . $fallbackDesc);

        return static::resolve(null, 'Tutor', $tutor->id, [
            'title' => "{$tutor->full_name} - {$mode} Tutor in {$city} | FindStudyRoom",
            'description' => $finalDesc,
            'focus_keyword' => "{$tutor->full_name} tutor {$city}",
            'secondary_keywords' => "home tutor in {$city}, online tutor {$subText}, private tuition {$city}",
            'long_tail_keywords' => "{$tutor->full_name} fees and experience, {$subText} tutor in {$city}",
            'canonical' => $canonical,
            'og_image' => $ogImage,
            'schema_type' => 'Person',
            'h1' => $tutor->full_name,
            'internal_links' => [
                ['label' => 'Browse All Tutors', 'url' => route('tutors.all')],
                ['label' => 'Find Study Libraries', 'url' => route('libraries.all')],
            ],
            'schemas' => [
                $personSchema,
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Tutors', 'url' => route('tutors.all')],
                    ['name' => $tutor->full_name, 'url' => $canonical],
                ]),
            ],
        ], "/tutor/{$slug}");
    }

    /**
     * Coaching Listing Page SEO (supports city/category filter awareness & pagination rel).
     */
    public static function forCoachingListing($coachings, ?string $city = null, ?string $category = null, ?string $search = null): array
    {
        $cityClean = trim((string) $city);
        $catClean = trim((string) $category);
        $isFiltered = $search !== null && trim($search) !== '';
        $hasPage = method_exists($coachings, 'currentPage') && $coachings->currentPage() > 1;

        $canonical = route('sports-hobby');
        if ($cityClean && !$catClean && !$isFiltered) {
            $canonical = route('sports-hobby', ['city' => $cityClean]);
        } elseif ($catClean && !$cityClean && !$isFiltered) {
            $canonical = route('sports-hobby', ['category' => $catClean]);
        }

        $robots = ($isFiltered || ($cityClean && $catClean)) ? 'noindex, follow' : 'index, follow';

        if ($cityClean && $catClean) {
            $title = "Best {$catClean} Coaching in {$cityClean} | FindStudyRoom";
            $h1 = "Best {$catClean} & Coaching Institutes in {$cityClean}";
            $focus = "best {$catClean} coaching in {$cityClean}";
        } elseif ($cityClean) {
            $title = "Best Coaching Institutes & Academies in {$cityClean}";
            $h1 = "Best Coaching Institutes & Academies in {$cityClean}";
            $focus = "best coaching institutes in {$cityClean}";
        } elseif ($catClean) {
            $title = "Best {$catClean} Coaching & Academies | FindStudyRoom";
            $h1 = "Best {$catClean} Academies & Coaching Centers";
            $focus = "{$catClean} coaching near me";
        } else {
            $title = 'Best Coaching Institutes, Sports & Hobby Academies';
            $h1 = 'Best Coaching Institutes, Sports & Hobby Sanctuaries';
            $focus = 'best coaching institutes near me';
        }

        $total = method_exists($coachings, 'total') ? $coachings->total() : $coachings->count();
        $locText = $cityClean ?: 'India';
        $pagination = static::paginationLinks($coachings);

        return static::resolve($cityClean || $catClean ? null : 'coachings.index', null, null, [
            'title' => $title . ($hasPage ? ' - Page ' . $coachings->currentPage() : ''),
            'description' => "Explore {$total}+ verified coaching institutes, competitive exam centers, martial arts dojos, and hobby academies in {$locText}. Compare fees, batches, and book free trial sessions.",
            'focus_keyword' => $focus,
            'secondary_keywords' => "competitive exam coaching in {$locText}, martial arts and sports coaching in {$locText}, verified coaching academies",
            'long_tail_keywords' => "best coaching institute in {$locText} with batch schedule and fees, book free trial coaching class",
            'canonical' => $canonical,
            'meta_robots' => $robots,
            'schema_type' => 'CollectionPage',
            'h1' => $h1,
            'content_blocks' => [
                [
                    'heading' => "Verified Coaching Institutes & Skill Academies in {$locText}",
                    'text' => "Selecting the right coaching institute shapes both exam readiness and practical skill mastery. On FindStudyRoom, learners in {$locText} can compare coaching centers, competitive academies, martial arts studios, and hobby centers side-by-side—checking real batch schedules, instructor credentials, monthly fee plans, and direct contact details.",
                ],
                [
                    'heading' => 'Check Class Schedules, Trial Sessions & Locations Before Joining',
                    'text' => 'Every institute profile presents verified schedules across morning, afternoon, evening, and weekend slots alongside transparent pricing and location landmarks. Prospective students can inquire directly or reserve an introductory trial session before enrolling in a full program.',
                ],
            ],
            'faqs' => [
                [
                    'question' => "How do I find the best coaching institutes in {$locText}?",
                    'answer' => "Filter academies by city or coaching category above, compare available courses, instructors, weekly schedules, and fee plans, and submit an inquiry directly through the academy profile.",
                ],
                [
                    'question' => 'Can I book a demo or trial class at listed institutes?',
                    'answer' => 'Many coaching institutes and movement studios listed on FindStudyRoom offer demo or trial sessions directly from their detail page.',
                ],
            ],
            'internal_links' => [
                ['label' => 'Browse Study Libraries', 'url' => route('libraries.all')],
                ['label' => 'Find Personal Tutors', 'url' => route('tutors.all')],
                ['label' => 'All Coaching Institutes', 'url' => route('sports-hobby')],
            ],
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'CollectionPage',
                    'name' => $h1,
                    'url' => $canonical,
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Coaching & Academies', 'url' => route('sports-hobby')],
                ]),
            ],
            'prev_url' => $pagination['prev_url'],
            'next_url' => $pagination['next_url'],
        ], ($cityClean || $catClean || $isFiltered) ? null : '/sports-and-hobby');
    }

    /**
     * Individual Coaching Institute Detail Page SEO.
     */
    public static function forCoachingDetail($coaching, $classes = null, $instructors = null, $plans = null): array
    {
        $name = $coaching->coaching_name ?: 'Coaching Institute';
        $city = $coaching->city ?: 'India';
        $type = $coaching->coaching_type ?: 'Coaching Institute';
        $slug = $coaching->slug ?: $coaching->id;
        $canonical = $slug === 'the-movement' ? route('the-movement') : route('coaching.show', $slug);
        $address = $coaching->full_address ?: trim(($coaching->area_locality ? $coaching->area_locality . ', ' : '') . $city, ', ');

        $classNames = $classes ? $classes->pluck('name')->filter()->take(5)->implode(', ') : '';
        $ogImage = $coaching->cover_image_url;

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['EducationalOrganization', 'LocalBusiness'],
            'name' => $name,
            'description' => static::fitDescription($coaching->short_description ?: ($coaching->description ?: "{$name} is a verified {$type} in {$city}.")),
            'image' => $ogImage,
            'url' => $canonical,
            'address' => array_filter([
                '@type' => 'PostalAddress',
                'streetAddress' => $address ?: $city,
                'addressLocality' => $city,
                'addressRegion' => $coaching->state ?: '',
                'postalCode' => $coaching->pincode ?: '',
                'addressCountry' => 'IN',
            ]),
        ];
        if (!empty($coaching->mobile_number)) {
            $orgSchema['telephone'] = $coaching->mobile_number;
        }

        $faqs = [
            [
                'question' => "What programs and classes are taught at {$name}?",
                'answer' => $classNames ? "{$name} offers training across {$classNames}. Check the curriculum and weekly class schedule sections above for full batch details." : "{$name} offers structured {$type} batches tailored for beginners and advanced learners in {$city}.",
            ],
            [
                'question' => "Where is {$name} located in {$city}?",
                'answer' => "{$name} is located at " . ($address ?: $city) . ($coaching->landmark ? " (near {$coaching->landmark})" : '') . '.',
            ],
        ];

        return static::resolve(null, 'Coaching', $coaching->id, [
            'title' => "{$name} - {$type} in {$city}",
            'description' => $coaching->short_description ?: "{$name} is a premier {$type} in {$city}" . ($classNames ? " offering {$classNames}" : '') . ". Check batch schedules, instructors, fees, and book a trial.",
            'focus_keyword' => "{$name} {$city}",
            'secondary_keywords' => "best {$type} in {$city}, " . ($classNames ?: "{$type} classes {$city}"),
            'long_tail_keywords' => "{$name} {$city} fees timings and address, {$type} near " . ($coaching->area_locality ?: $city),
            'canonical' => $canonical,
            'og_image' => $ogImage,
            'schema_type' => 'EducationalOrganization',
            'h1' => $name,
            'faqs' => $faqs,
            'internal_links' => [
                ['label' => 'All Coaching Institutes', 'url' => route('sports-hobby')],
                ['label' => 'Study Libraries in ' . $city, 'url' => route('libraries.all')],
                ['label' => 'Find Tutors', 'url' => route('tutors.all')],
            ],
            'schemas' => [
                $orgSchema,
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Coaching & Academies', 'url' => route('sports-hobby')],
                    ['name' => $name, 'url' => $canonical],
                ]),
            ],
        ], "/coaching/{$slug}");
    }

    /**
     * Blog Index Listing Page SEO.
     */
    public static function forBlogListing($blogs): array
    {
        $titles = $blogs->take(4)->pluck('title')->implode(', ');

        return static::resolve('blogs.index', null, null, [
            'title' => 'Study Tips, Exam Guides & Library Blogs | FindStudyRoom',
            'description' => 'Read expert study guides, UPSC/NEET/JEE preparation tips, and reading library comparison blogs on FindStudyRoom to boost daily focus and exam results.',
            'focus_keyword' => 'study tips and exam preparation blogs',
            'secondary_keywords' => 'how to study in a reading library, UPSC preparation tips, library vs home study',
            'long_tail_keywords' => 'best study habits for competitive exams in India, how to choose a quiet reading room',
            'canonical' => route('blogs.index'),
            'schema_type' => 'CollectionPage',
            'h1' => 'Latest Study Stories, Exam Guides & Student Tips',
            'content_blocks' => [
                [
                    'heading' => 'Informational Guides for Competitive Exam Aspirants',
                    'text' => 'Preparing effectively requires both the right study space and evidence-backed study routines. Our editorial blog answers common student questions—from choosing between a reading library and studying at home to managing exam revision schedules, time blocking, and staying consistent during UPSC, JEE, NEET, and SSC preparation.' . ($titles ? " Recent articles include: {$titles}." : ''),
                ],
            ],
            'internal_links' => [
                ['label' => 'Find Study Libraries', 'url' => route('libraries.all')],
                ['label' => 'Explore Verified Tutors', 'url' => route('tutors.all')],
                ['label' => 'Coaching Academies', 'url' => route('sports-hobby')],
            ],
            'schemas' => [
                [
                    '@context' => 'https://schema.org',
                    '@type' => 'Blog',
                    'name' => 'FindStudyRoom Study & Exam Blog',
                    'url' => route('blogs.index'),
                ],
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Blogs', 'url' => route('blogs.index')],
                ]),
            ],
        ], '/blog');
    }

    /**
     * Blog Detail Page SEO (with Article Schema + Breadcrumbs + related links).
     */
    public static function forBlogDetail($blog, $relatedBlogs = null): array
    {
        $canonical = route('blogs.show', $blog->slug);
        $ogImage = $blog->featured_image ? asset('public/uploads/blogs/' . $blog->featured_image) : asset('public/uploads/logo.svg');
        $metaDescClean = trim(strip_tags((string) $blog->meta_description));
        $shortClean = trim(strip_tags((string) $blog->short_description));
        $bodyExcerpt = trim(preg_replace('/\s+/', ' ', strip_tags((string) $blog->content)));
        $rawDesc = mb_strlen($metaDescClean) >= 90
            ? $metaDescClean
            : (mb_strlen($shortClean) >= 90 ? $shortClean : trim(($shortClean ?: $metaDescClean) . ' ' . $bodyExcerpt));
        $resolvedTitle = mb_strlen(trim((string) $blog->meta_title)) >= 40 ? $blog->meta_title : $blog->title;

        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $blog->title,
            'description' => static::fitDescription($rawDesc),
            'image' => $ogImage,
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $canonical],
            'author' => [
                '@type' => 'Person',
                'name' => $blog->author_name ?: 'FindStudyRoom Editorial Team',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'FindStudyRoom',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('public/uploads/logo.svg'),
                ],
            ],
            'datePublished' => optional($blog->published_at ?? $blog->created_at)->toAtomString(),
            'dateModified' => optional($blog->updated_at ?? $blog->published_at ?? $blog->created_at)->toAtomString(),
        ];

        $links = [
            ['label' => 'All Study Blogs', 'url' => route('blogs.index')],
            ['label' => 'Find Study Libraries Near You', 'url' => route('libraries.all')],
            ['label' => 'Find Verified Tutors', 'url' => route('tutors.all')],
        ];
        if ($relatedBlogs) {
            foreach ($relatedBlogs->take(3) as $rb) {
                $links[] = ['label' => Str::limit($rb->title, 45), 'url' => route('blogs.show', $rb->slug)];
            }
        }

        return static::resolve(null, 'Blog', $blog->id, [
            'title' => $resolvedTitle,
            'description' => $rawDesc,
            'focus_keyword' => $blog->title,
            'secondary_keywords' => $blog->meta_keywords ?: 'study library guide, exam preparation tips, student focus',
            'long_tail_keywords' => "how to {$blog->title}, student study tips FindStudyRoom",
            'canonical' => $canonical,
            'og_image' => $ogImage,
            'og_type' => 'article',
            'schema_type' => 'Article',
            'h1' => $blog->title,
            'internal_links' => $links,
            'schemas' => [
                $articleSchema,
                static::breadcrumbSchema([
                    ['name' => 'Home', 'url' => url('/')],
                    ['name' => 'Blogs', 'url' => route('blogs.index')],
                    ['name' => $blog->title, 'url' => $canonical],
                ]),
            ],
        ], "/blog/{$blog->slug}");
    }

    /**
     * Static or standalone route SEO wrapper.
     */
    public static function forStaticPage(string $key, array $defaults, ?string $path = null): array
    {
        return static::resolve($key, null, null, $defaults, $path);
    }

    /**
     * Non-indexable (noindex, nofollow) pages such as search results, auth, dashboards.
     */
    public static function forNoindexPage(string $title, string $description, ?string $canonical = null): array
    {
        return [
            'title' => static::fitTitle($title),
            'description' => static::fitDescription($description),
            'keywords' => '',
            'canonical' => $canonical ?: url()->current(),
            'meta_robots' => 'noindex, nofollow',
            'og_title' => static::fitTitle($title),
            'og_description' => static::fitDescription($description),
            'og_image' => asset('public/uploads/logo.svg'),
            'og_type' => 'website',
            'schemas' => [],
            'prev_url' => null,
            'next_url' => null,
        ];
    }
}
