<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="{{ $seoMeta['robots'] ?? 'index, follow' }}">
  <title>{{ $seoMeta['title'] ?? ($institute->name . ' — FindStudyRoom') }}</title>
  <meta name="description" content="{{ $seoMeta['description'] ?? ($institute->tagline ?? '') }}">
  <link rel="canonical" href="{{ $seoMeta['canonical'] ?? $institute->public_url }}">
  <meta property="og:title" content="{{ $seoMeta['title'] ?? $institute->name }}">
  <meta property="og:description" content="{{ $seoMeta['description'] ?? ($institute->tagline ?? '') }}">
  <meta property="og:image" content="{{ $seoMeta['og_image'] ?? $institute->cover_image_url }}">
  <meta property="og:url" content="{{ $seoMeta['canonical'] ?? $institute->public_url }}">
  <meta property="og:type" content="website">
  <link rel="icon" type="image/svg+xml" href="{{ asset('public/uploads/fav.svg') }}">
  @if(!empty($seoMeta['schemas']))
    @foreach($seoMeta['schemas'] as $schemaNode)
      <script type="application/ld+json">{!! json_encode($schemaNode, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endforeach
  @endif

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    globalThis.tailwind = globalThis.tailwind || {};
    globalThis.tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#2563EB',
            'on-primary': '#FFFFFF',
            'primary-container': '#EEF0FF',
            'on-primary-container': '#002A78',
            'secondary': '#22C55E',
            'on-secondary': '#002109',
            'secondary-container': '#DCFCE7',
            'on-secondary-container': '#005321',
            'accent': '#F59E0B',
            'on-accent': '#2A1700',
            'accent-container': '#FEF3C7',
            'on-accent-container': '#653E00',
            'surface': '#F8FAFC',
            'on-surface': '#0F172A',
            'surface-container-lowest': '#FFFFFF',
            'surface-container-low': '#F1F5F9',
            'surface-container': '#E2E8F0',
            'surface-container-high': '#CBD5E1',
            'on-surface-variant': '#64748B',
            'outline': '#94A3B8',
            'outline-variant': '#E2E8F0',
            'error': '#DC2626',
            'on-error': '#FFFFFF',
            'error-container': '#FEE2E2',
            'on-error-container': '#7F1D1D',
          },
          borderRadius: {
            'sm': '6px',
            'DEFAULT': '10px',
            'md': '12px',
            'lg': '16px',
            'xl': '20px',
            'full': '9999px',
          },
          fontFamily: {
            'display': ['"Poppins"', 'sans-serif'],
            'headline': ['"Poppins"', 'sans-serif'],
            'title': ['"Inter"', 'sans-serif'],
            'body': ['"Inter"', 'sans-serif'],
            'label': ['"Inter"', 'sans-serif'],
          },
          fontSize: {
            'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'display-lg-mobile': ['26px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-lg': ['28px', { lineHeight: '36px', letterSpacing: '-0.3px', fontWeight: '700' }],
            'headline-md': ['22px', { lineHeight: '30px', letterSpacing: '-0.2px', fontWeight: '600' }],
            'headline-sm': ['18px', { lineHeight: '26px', fontWeight: '600' }],
            'title-lg': ['16px', { lineHeight: '24px', fontWeight: '600' }],
            'title-md': ['15px', { lineHeight: '22px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', fontWeight: '600' }],
            'body-lg': ['16px', { lineHeight: '26px', fontWeight: '400' }],
            'body-md': ['14px', { lineHeight: '22px', fontWeight: '400' }],
            'body-sm': ['12px', { lineHeight: '18px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', fontWeight: '600' }],
            'label-md': ['12px', { lineHeight: '16px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.2px', fontWeight: '600' }],
          },
        },
      },
    };
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; scroll-padding-top: 84px; }
    .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  </style>
</head>
@php
    $courses = collect($institute->courses ?? []);
    $categories = $courses->pluck('category_label', 'category')->filter()->unique();
    $faculty = collect($institute->faculty ?? []);
    $featuredFacilities = collect($institute->featured_facilities ?? []);
    $facilityTags = collect($institute->facility_tags ?? []);
    $gallery = collect($institute->gallery ?? []);
    $resultStats = collect($institute->result_stats ?? []);
    $toppers = collect($institute->toppers ?? []);
    $quickMetrics = collect($institute->quick_metrics ?? []);
    $aboutCards = collect($institute->about_cards ?? []);
    $examTags = collect($institute->exam_tags ?? []);
    $breakdown = $institute->rating_breakdown ?? ['5' => 78, '4' => 16, '3' => 4, '2' => 1, '1' => 1];
    $phoneHref = $institute->phone ? 'tel:' . preg_replace('/[^+\d]/', '', $institute->phone) : '#enquiry-sidebar';
@endphp
<body class="bg-surface text-on-surface font-body antialiased min-h-screen overflow-x-hidden pb-20 lg:pb-0">

  <!-- Top Navigation Bar -->
  <header class="sticky top-0 z-40 bg-surface-container-lowest border-b border-outline-variant">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-14 sm:h-16 flex items-center justify-between gap-3 sm:gap-6">
      <div class="flex items-center gap-4 sm:gap-8 min-w-0">
        <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-2.5 shrink-0">
          <div class="w-8 h-8 sm:w-9 sm:h-9 rounded-md bg-primary text-on-primary flex items-center justify-center">
            <span class="material-symbols-outlined text-[18px] sm:text-[20px]" aria-hidden="true">menu_book</span>
          </div>
          <span class="font-display text-title-md sm:text-title-lg text-on-surface truncate">FindStudyRoom</span>
        </a>
        <nav aria-label="Primary" class="hidden md:flex items-center gap-6">
          <a href="{{ route('coaching-institute.index') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Coaching</a>
          <a href="{{ route('libraries.all') }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Libraries</a>
          <a href="#results" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Results</a>
          <a href="#reviews" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors">Reviews</a>
        </nav>
      </div>
      <div class="flex items-center md:hidden shrink-0">
        <button id="mobile-nav-toggle" type="button" aria-label="Toggle Menu" aria-expanded="false" class="w-9 h-9 rounded-md border border-outline-variant text-on-surface flex items-center justify-center hover:bg-surface-container-low">
          <span id="mobile-nav-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">menu</span>
        </button>
      </div>
    </div>
    <!-- Mobile Navigation Drawer -->
    <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-outline-variant bg-surface-container-lowest px-4 py-3 flex flex-col gap-2">
      <a href="{{ route('coaching-institute.index') }}" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">All Coaching Institutes</a>
      <a href="{{ route('libraries.all') }}" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Study Libraries</a>
      <a href="#courses" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Coaching Programs</a>
      <a href="#facilities" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Facilities</a>
      <a href="#results" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Results &amp; Toppers</a>
      <a href="#reviews" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Student Reviews</a>
      <a href="#location" class="mobile-nav-link py-2 px-2 rounded-md font-label text-label-md text-on-surface hover:bg-surface-container-low">Location &amp; Contact</a>
    </div>
  </header>

  <main id="top" class="max-w-[1200px] mx-auto px-3 sm:px-6 pt-2 sm:pt-3 pb-8 flex flex-col gap-6 sm:gap-8">

    <!-- B. Institute Hero Section -->
    <section aria-label="Institute Overview" class="bg-surface-container-lowest rounded-lg border border-outline-variant shadow-sm overflow-hidden">
      <div class="relative h-44 sm:h-56 md:h-64 w-full bg-surface-container-low">
        <img src="{{ $institute->cover_image_url }}" alt="{{ $institute->name }} campus banner" class="w-full h-full object-cover object-[center_25%]">
        <div class="absolute top-3 right-3 sm:top-4 sm:right-4 flex items-center gap-2">
          <button id="wishlist-btn" type="button" aria-label="Save to Wishlist" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-2 rounded-full bg-surface-container-lowest/95 text-on-surface border border-outline-variant shadow-sm hover:bg-surface-container-low transition-colors">
            <span id="wishlist-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">favorite_border</span>
            <span id="wishlist-label" class="hidden sm:inline font-label text-label-md">Save to Wishlist</span>
          </button>
          <button id="share-btn" type="button" aria-label="Share Profile" class="inline-flex items-center gap-1.5 px-2.5 sm:px-3.5 py-2 rounded-full bg-surface-container-lowest/95 text-on-surface border border-outline-variant shadow-sm hover:bg-surface-container-low transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">share</span>
            <span id="share-label" class="hidden sm:inline font-label text-label-md">Share Profile</span>
          </button>
        </div>
      </div>

      <div class="p-4 sm:p-6 md:p-8 flex flex-col gap-5 sm:gap-6">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-5 sm:gap-6">
          <div class="flex flex-col sm:flex-row items-start gap-3 sm:gap-5 min-w-0">
            <img src="{{ $institute->logo_url }}" alt="{{ $institute->name }} Logo" class="w-16 h-16 sm:w-20 sm:h-20 rounded-lg border border-outline-variant object-cover bg-surface-container-lowest shrink-0 -mt-12 sm:-mt-14 relative z-10 shadow-sm">
            <div class="flex flex-col gap-2 min-w-0">
              <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-on-surface text-balance">
                  {{ $institute->name }}
                </h1>
                @if($institute->is_verified)
                <span role="status" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label">
                  <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
                  <span class="text-label-md">Verified Institute</span>
                </span>
                @endif
              </div>

              <div class="flex flex-wrap items-center gap-x-4 sm:gap-x-5 gap-y-2 text-body-sm sm:text-body-md text-on-surface-variant">
                <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label">
                  <span class="material-symbols-outlined text-[16px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">star</span>
                  <span class="text-label-md tabular-nums">{{ number_format($institute->rating, 1) }} (<span id="hero-review-count">{{ number_format($institute->review_count) }}</span> Reviews)</span>
                </span>
                @if($institute->full_location)
                <span class="inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[18px] text-primary shrink-0" aria-hidden="true">location_on</span>
                  <span>{{ collect([$institute->address, $institute->city, $institute->state])->filter()->implode(', ') }}</span>
                </span>
                @endif
                @if($institute->established_year)
                <span class="inline-flex items-center gap-1.5">
                  <span class="material-symbols-outlined text-[18px] text-on-surface-variant shrink-0" aria-hidden="true">calendar_today</span>
                  <span class="tabular-nums">Est. {{ $institute->established_year }}</span>
                </span>
                @endif
              </div>
            </div>
          </div>
        </div>

        @if($institute->tagline)
        <p class="font-body text-body-md sm:text-body-lg text-on-surface-variant max-w-3xl text-pretty">
          {{ $institute->tagline }}
        </p>
        @endif

        <div class="flex flex-wrap items-center justify-between gap-4 pt-2 border-t border-outline-variant">
          <div class="flex flex-wrap items-center gap-2">
            @foreach($examTags as $tag)
              <span class="px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm sm:text-label-md">{{ $tag }}</span>
            @endforeach
          </div>

          <div class="w-full sm:w-auto grid grid-cols-2 sm:flex sm:flex-wrap items-center gap-2.5 sm:gap-3">
            <a href="#enquiry-sidebar" id="hero-enquire-trigger" class="col-span-2 sm:col-span-1 inline-flex items-center justify-center gap-2 px-5 sm:px-6 py-2.5 sm:py-3 rounded-md bg-primary text-on-primary font-label hover:opacity-95 transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
              <span class="text-label-lg">Enquire Now</span>
            </a>
            @if($institute->phone)
            <a href="{{ $phoneHref }}" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-md bg-surface-container-lowest text-primary border border-primary/30 font-label hover:bg-primary-container transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">call</span>
              <span class="text-label-md sm:text-label-lg">Call Now</span>
            </a>
            @endif
            <a href="#location" class="inline-flex items-center justify-center gap-2 px-4 sm:px-5 py-2.5 sm:py-3 rounded-md bg-surface-container-lowest text-on-surface border border-outline-variant font-label hover:bg-surface-container-low transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions</span>
              <span class="text-label-md sm:text-label-lg">Directions</span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- C. Quick Information Cards -->
    @if($quickMetrics->isNotEmpty())
    <section aria-label="Quick Institute Metrics" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
      @foreach($quickMetrics as $metric)
      @php
        $badgeColorClass = match($metric['color'] ?? 'primary') {
            'secondary' => 'bg-secondary-container text-on-secondary-container',
            'accent' => 'bg-accent-container text-on-accent-container',
            default => 'bg-primary-container text-primary',
        };
      @endphp
      <div class="bg-surface-container-lowest rounded-lg border border-outline-variant p-3.5 sm:p-5 shadow-sm flex items-center gap-3 sm:gap-4">
        <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-md {{ $badgeColorClass }} flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px] sm:text-[24px]" aria-hidden="true">{{ $metric['icon'] ?? 'school' }}</span>
        </div>
        <div class="min-w-0">
          <p class="text-body-sm text-on-surface-variant truncate">{{ $metric['label'] ?? '' }}</p>
          <p class="font-headline text-title-md sm:text-headline-md text-on-surface tabular-nums truncate">{{ $metric['value'] ?? '' }}</p>
        </div>
      </div>
      @endforeach
    </section>
    @endif

    <!-- Section Jump Navigation -->
    <nav id="section-jump-nav" aria-label="Page sections" class="bg-surface-container-lowest rounded-lg border border-outline-variant px-4 py-2.5 flex items-center gap-2 overflow-x-auto">
      <a href="#about" class="section-jump-link px-3.5 py-2 rounded-md bg-primary-container text-on-primary-container font-label text-label-md whitespace-nowrap">About</a>
      @if($courses->isNotEmpty())<a href="#courses" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Courses &amp; Fees</a>@endif
      @if($faculty->isNotEmpty())<a href="#faculty" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Faculty</a>@endif
      @if($featuredFacilities->isNotEmpty() || $facilityTags->isNotEmpty())<a href="#facilities" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Facilities</a>@endif
      @if($gallery->isNotEmpty())<a href="#gallery" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Gallery</a>@endif
      @if($resultStats->isNotEmpty() || $toppers->isNotEmpty())<a href="#results" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Results</a>@endif
      <a href="#reviews" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Reviews</a>
      <a href="#location" class="section-jump-link px-3.5 py-2 rounded-md text-on-surface-variant hover:bg-surface-container-low font-label text-label-md whitespace-nowrap">Location</a>
    </nav>

    <!-- Two-Column Layout: 8-Col Main Content + 4-Col Sticky Enquiry Sidebar -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">

      <!-- Left Main Content (8 Columns) -->
      <div class="lg:col-span-8 flex flex-col gap-7 sm:gap-10 min-w-0">

        <!-- D. About Institute -->
        <section id="about" class="scroll-mt-20 sm:scroll-mt-24 bg-surface-container-lowest rounded-lg border border-outline-variant p-4 sm:p-6 md:p-7 shadow-sm flex flex-col gap-5">
          <h2 class="font-headline text-headline-md text-on-surface">{{ $institute->about_heading ?: 'About ' . $institute->name }}</h2>
          <div class="flex flex-col gap-4 text-body-md text-on-surface-variant text-pretty">
            @if($institute->about_intro)
              <p>{{ $institute->about_intro }}</p>
            @endif

            @if($aboutCards->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
              @foreach($aboutCards as $card)
              <div class="p-4 rounded-md bg-surface border border-outline-variant flex flex-col gap-1.5">
                <h3 class="font-title text-title-sm text-on-surface flex items-center gap-2">
                  <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">{{ $card['icon'] ?? 'psychology' }}</span>
                  {{ $card['title'] ?? '' }}
                </h3>
                <p class="text-body-sm text-on-surface-variant">{{ $card['description'] ?? '' }}</p>
              </div>
              @endforeach
            </div>
            @endif

            @if($institute->about_specialization)
            <div id="about-more" class="hidden pt-1 flex flex-col gap-2">
              <p>{{ $institute->about_specialization }}</p>
            </div>
            @endif
          </div>
          @if($institute->about_specialization)
          <div>
            <button id="read-more-btn" type="button" class="inline-flex items-center gap-1.5 font-label text-label-md text-primary hover:underline">
              <span id="read-more-label">Read More</span>
              <span id="read-more-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">expand_more</span>
            </button>
          </div>
          @endif
        </section>

        <!-- E. Courses & Programs -->
        @if($courses->isNotEmpty())
        <section id="courses" class="scroll-mt-20 sm:scroll-mt-24 flex flex-col gap-5">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              @php $secCourses = $institute->sectionText('courses', 'Courses & Programs', 'Compare batch durations, learning modes, and transparent fee structures.'); @endphp
              <h2 class="font-headline text-headline-md text-on-surface">{{ $secCourses['heading'] }}</h2>
              @if($secCourses['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secCourses['subtitle'] }}</p>@endif
            </div>
            <button id="view-all-courses-btn" type="button" class="font-label text-label-lg text-primary hover:underline">
              View All Courses ({{ $courses->count() }})
            </button>
          </div>

          @if($categories->count() > 1)
          <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Course Categories">
            <button type="button" data-filter="all" class="course-filter-btn px-4 py-2 rounded-full bg-primary text-on-primary font-label text-label-md">All Courses</button>
            @foreach($categories as $catSlug => $catLabel)
              <button type="button" data-filter="{{ $catSlug }}" class="course-filter-btn px-4 py-2 rounded-full bg-surface-container-lowest border border-outline-variant text-on-surface-variant hover:bg-surface-container-low font-label text-label-md">{{ $catLabel }}</button>
            @endforeach
          </div>
          @endif

          <div id="courses-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5 items-stretch">
            @foreach($courses as $course)
            @php
              $isAccent = ($course['badge_variant'] ?? 'success') === 'accent';
              $badgeBg = $isAccent ? 'bg-accent-container text-on-accent-container' : 'bg-secondary-container text-on-secondary-container';
              $badgeIcon = $isAccent ? 'bolt' : 'check_circle';
            @endphp
            <article data-category="{{ $course['category'] ?? 'general' }}" class="course-card bg-surface-container-lowest rounded-lg border border-outline-variant p-5 shadow-sm flex flex-col justify-between gap-4 h-full">
              <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                  <span class="px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">{{ $course['category_label'] ?? 'Course' }}</span>
                  @if(!empty($course['badge_text']))
                  <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full {{ $badgeBg }} font-label text-label-sm">
                    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $badgeIcon }}</span>
                    {{ $course['badge_text'] }}
                  </span>
                  @endif
                </div>
                <h3 class="font-headline text-title-lg text-on-surface">{{ $course['title'] ?? '' }}</h3>
                <div class="grid grid-cols-2 gap-2 text-body-sm text-on-surface-variant">
                  @if(!empty($course['duration']))
                  <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>
                    <span>{{ $course['duration'] }}</span>
                  </div>
                  @endif
                  @if(!empty($course['mode']))
                  <div class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">laptop_chromebook</span>
                    <span>{{ $course['mode'] }}</span>
                  </div>
                  @endif
                </div>
                <div class="pt-2 flex items-baseline justify-between border-t border-outline-variant">
                  <span class="text-body-sm text-on-surface-variant">Course Fee</span>
                  <span class="font-headline text-headline-sm text-on-surface tabular-nums">{{ $course['fee_label'] ?? 'Enquire for Fees' }}</span>
                </div>
              </div>
              <footer class="flex items-center gap-3">
                <button type="button"
                  data-course-title="{{ $course['title'] ?? '' }}"
                  data-course-category="{{ $course['category_label'] ?? '' }}"
                  data-course-duration="{{ $course['duration'] ?? '' }}"
                  data-course-mode="{{ $course['mode'] ?? '' }}"
                  data-course-fee="{{ $course['fee_label'] ?? '' }}"
                  data-course-details="{{ $course['details'] ?? 'Contact the institute counselling desk for full batch schedule, syllabus modules, and demo dates.' }}"
                  class="course-details-btn flex-1 px-3.5 py-2.5 rounded-md border border-outline-variant text-on-surface hover:bg-surface-container-low font-label text-label-md">
                  View Course Details
                </button>
                <button type="button" data-course="{{ $course['title'] ?? '' }}" class="course-enquire-btn flex-1 px-3.5 py-2.5 rounded-md bg-primary text-on-primary hover:opacity-95 font-label text-label-md">
                  Enquire Now
                </button>
              </footer>
            </article>
            @endforeach
          </div>
        </section>
        @endif

        <!-- F. Faculty & Mentors -->
        @if($faculty->isNotEmpty())
        <section id="faculty" class="scroll-mt-20 sm:scroll-mt-24 flex flex-col gap-5">
          <div>
            @php $secFaculty = $institute->sectionText('faculty', 'Faculty & Mentors', 'Learn from full-time subject specialists with proven exam mentorship.'); @endphp
            <h2 class="font-headline text-headline-md text-on-surface">{{ $secFaculty['heading'] }}</h2>
            @if($secFaculty['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secFaculty['subtitle'] }}</p>@endif
          </div>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
            @foreach($faculty as $member)
            <article class="bg-surface-container-lowest rounded-lg border border-outline-variant p-5 shadow-sm flex flex-col gap-3 h-full">
              <div class="flex flex-col items-start gap-2.5">
                @php $facultyFallback = 'https://ui-avatars.com/api/?name=' . urlencode($member['name'] ?? 'Mentor') . '&background=2563EB&color=fff'; @endphp
                <img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($member['photo'] ?? null, $facultyFallback) }}" onerror="this.onerror=null;this.src='{{ $facultyFallback }}';" alt="{{ $member['name'] ?? 'Faculty' }}" class="w-16 h-16 rounded-full object-cover border border-outline-variant shrink-0">
                <div>
                  <h3 class="font-title text-title-md text-on-surface">{{ $member['name'] ?? '' }}</h3>
                  <p class="font-label text-label-md text-primary">{{ $member['role'] ?? '' }}</p>
                </div>
              </div>
              <div class="flex flex-col gap-1 text-body-sm text-on-surface-variant">
                @if(!empty($member['experience']))<span><strong>Experience:</strong> {{ $member['experience'] }}</span>@endif
                @if(!empty($member['qualification']))<span><strong>Qualification:</strong> {{ $member['qualification'] }}</span>@endif
              </div>
              @if(!empty($member['bio']))
              <p class="text-body-sm text-on-surface-variant text-pretty">{{ $member['bio'] }}</p>
              @endif
            </article>
            @endforeach
          </div>
        </section>
        @endif

        <!-- G. Infrastructure & Facilities -->
        @if($featuredFacilities->isNotEmpty() || $facilityTags->isNotEmpty())
        <section id="facilities" class="scroll-mt-20 sm:scroll-mt-24 flex flex-col gap-5">
          <div>
            @php $secFacilities = $institute->sectionText('facilities', 'Infrastructure & Facilities', 'Designed for focused, distraction-free study from morning to evening.'); @endphp
            <h2 class="font-headline text-headline-md text-on-surface">{{ $secFacilities['heading'] }}</h2>
            @if($secFacilities['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secFacilities['subtitle'] }}</p>@endif
          </div>

          @if($featuredFacilities->isNotEmpty())
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            @foreach($featuredFacilities as $fac)
            <div class="bg-surface-container-lowest rounded-lg border border-outline-variant overflow-hidden shadow-sm">
              <img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($fac['image'] ?? null) }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop';" onclick="openLightbox(this.src, '{{ addslashes($fac['title'] ?? 'Facility') }}')" alt="{{ $fac['title'] ?? 'Facility' }}" class="w-full h-44 object-cover cursor-pointer hover:opacity-90 transition">
              <div class="p-4 flex items-center gap-3">
                <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">{{ $fac['icon'] ?? 'apartment' }}</span>
                <div>
                  <h3 class="font-title text-title-md text-on-surface">{{ $fac['title'] ?? '' }}</h3>
                  <p class="text-body-sm text-on-surface-variant">{{ $fac['subtitle'] ?? '' }}</p>
                </div>
              </div>
            </div>
            @endforeach
          </div>
          @endif

          @if($facilityTags->isNotEmpty())
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($facilityTags as $ftag)
            <div class="bg-surface-container-lowest rounded-lg border border-outline-variant p-4 flex items-center gap-3">
              <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">{{ $ftag['icon'] ?? 'check_circle' }}</span>
              <span class="font-title text-title-sm text-on-surface">{{ $ftag['label'] ?? '' }}</span>
            </div>
            @endforeach
          </div>
          @endif
        </section>
        @endif

        <!-- H. Photos & Videos Gallery -->
        @if($gallery->isNotEmpty())
        <section id="gallery" class="scroll-mt-20 sm:scroll-mt-24 flex flex-col gap-5">
          <div>
            @php $secGallery = $institute->sectionText('gallery', 'Photos & Videos Gallery', 'Campus tour, classrooms, reading room, and highlights.'); @endphp
            <h2 class="font-headline text-headline-md text-on-surface">{{ $secGallery['heading'] }}</h2>
            @if($secGallery['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secGallery['subtitle'] }}</p>@endif
          </div>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($gallery as $gItem)
            @php $gImgUrl = \App\Models\CoachingInstitute::resolveMediaUrl($gItem['image'] ?? null); @endphp
            <div class="rounded-lg overflow-hidden border border-outline-variant bg-surface-container-lowest">
              <img src="{{ $gImgUrl }}" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop';" alt="{{ $gItem['title'] ?? 'Gallery Photo' }}" onclick="openLightbox(this.src, '{{ addslashes($gItem['title'] ?? 'Gallery Photo') }}')" class="w-full h-36 object-cover cursor-pointer hover:opacity-90 transition">
              @if(!empty($gItem['is_video']))
                <a href="{{ !empty($gItem['video_url']) ? $gItem['video_url'] : '#enquiry-sidebar' }}" @if(!empty($gItem['video_url'])) target="_blank" rel="noopener noreferrer" @endif class="px-3 py-2 flex items-center gap-2 text-primary font-label text-label-md hover:underline">
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">play_circle</span>
                  <span>{{ $gItem['title'] ?? 'Watch Video' }}</span>
                </a>
              @else
                <p class="px-3 py-2 text-label-md text-on-surface">{{ $gItem['title'] ?? '' }}</p>
              @endif
            </div>
            @endforeach
          </div>
        </section>
        @endif

        <!-- I. Results & Achievements -->
        @if($resultStats->isNotEmpty() || $toppers->isNotEmpty())
        <section id="results" class="scroll-mt-20 sm:scroll-mt-24 bg-surface-container-lowest rounded-lg border border-outline-variant p-4 sm:p-6 shadow-sm flex flex-col gap-5 sm:gap-6">
          <div>
            @php $secResults = $institute->sectionText('results', 'Results & Achievements', $institute->results_subtitle ?: 'Verified student selections and exam milestones.'); @endphp
            <h2 class="font-headline text-headline-md text-on-surface">{{ $secResults['heading'] }}</h2>
            @if($secResults['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secResults['subtitle'] }}</p>@endif
          </div>

          @if($resultStats->isNotEmpty())
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($resultStats as $stat)
            @php
              $numColor = match($stat['color'] ?? 'primary') {
                  'secondary' => 'text-on-secondary-container',
                  'accent' => 'text-on-accent-container',
                  default => 'text-primary',
              };
            @endphp
            <div class="p-4 rounded-md bg-surface border border-outline-variant">
              <p class="font-headline text-headline-lg {{ $numColor }} tabular-nums">{{ $stat['value'] ?? '' }}</p>
              <p class="text-body-sm text-on-surface-variant">{{ $stat['label'] ?? '' }}</p>
            </div>
            @endforeach
          </div>
          @endif

          @if($toppers->isNotEmpty())
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($toppers as $topper)
            <div class="p-4 rounded-md border border-outline-variant flex items-start gap-4">
              @php $topperFallback = 'https://ui-avatars.com/api/?name=' . urlencode($topper['name'] ?? 'Topper') . '&background=22C55E&color=fff'; @endphp
              <img src="{{ \App\Models\CoachingInstitute::resolveMediaUrl($topper['photo'] ?? null, $topperFallback) }}" onerror="this.onerror=null;this.src='{{ $topperFallback }}';" alt="{{ $topper['name'] ?? 'Topper' }}" class="w-14 h-14 rounded-full object-cover shrink-0">
              <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-2">
                  <h3 class="font-title text-title-sm text-on-surface">{{ $topper['name'] ?? '' }}</h3>
                  @if(!empty($topper['rank_badge']))
                  <span class="px-2 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm">{{ $topper['rank_badge'] }}</span>
                  @endif
                </div>
                @if(!empty($topper['quote']))
                <p class="text-body-sm text-on-surface-variant text-pretty">"{{ $topper['quote'] }}"</p>
                @endif
              </div>
            </div>
            @endforeach
          </div>
          @endif
        </section>
        @endif

        <!-- J. Student Reviews & Ratings -->
        <section id="reviews" class="scroll-mt-20 sm:scroll-mt-24 bg-surface-container-lowest rounded-lg border border-outline-variant p-4 sm:p-6 shadow-sm flex flex-col gap-5 sm:gap-6">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              @php $secReviews = $institute->sectionText('reviews', 'Student Reviews & Ratings', 'Feedback from verified enrolled students.'); @endphp
              <h2 class="font-headline text-headline-md text-on-surface">{{ $secReviews['heading'] }}</h2>
              @if($secReviews['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secReviews['subtitle'] }}</p>@endif
            </div>
            <button id="write-review-btn" type="button" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md border border-primary/30 text-primary hover:bg-primary-container font-label text-label-md transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">rate_review</span>
              <span>Write a Review</span>
            </button>
          </div>

          <form id="write-review-panel" class="hidden p-4 rounded-md border border-primary/25 bg-surface flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="font-title text-title-sm text-on-surface">Share Your Experience</span>
              <button type="button" id="close-review-panel" class="text-body-sm text-on-surface-variant hover:text-on-surface">Cancel</button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
              <input type="text" id="review-name-input" required placeholder="Your Name *" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3 py-2 text-body-md text-on-surface focus:border-primary focus:outline-none">
              <input type="text" id="review-batch-input" placeholder="Course / Batch (optional)" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3 py-2 text-body-md text-on-surface focus:border-primary focus:outline-none">
              <select id="review-rating-input" class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3 py-2 text-body-md text-on-surface focus:border-primary focus:outline-none">
                <option value="5.0">5.0 ★ — Excellent</option>
                <option value="4.5">4.5 ★ — Very Good</option>
                <option value="4.0">4.0 ★ — Good</option>
                <option value="3.5">3.5 ★ — Average</option>
              </select>
            </div>
            <textarea id="review-text-input" rows="2" required placeholder="Write a brief review about teaching, batches, or campus..." class="w-full rounded-md border border-outline-variant bg-surface-container-lowest px-3 py-2 text-body-md text-on-surface focus:border-primary focus:outline-none"></textarea>
            <div class="flex items-center justify-between gap-2">
              <span id="review-submit-msg" class="hidden text-body-sm text-on-secondary-container font-label">Thank you! Your review has been published below.</span>
              <button type="submit" class="ml-auto px-4 py-2 rounded-md bg-primary text-on-primary font-label text-label-md hover:opacity-95">Submit Review</button>
            </div>
          </form>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center p-5 rounded-md bg-surface border border-outline-variant">
            <div class="md:col-span-4 flex flex-col items-center justify-center text-center gap-1 md:border-r border-outline-variant md:pr-4">
              <span class="font-display text-display-lg text-on-surface tabular-nums">{{ number_format($institute->rating, 1) }}</span>
              <div class="flex items-center gap-0.5 text-accent">
                @for($i = 1; $i <= 5; $i++)
                  <span class="material-symbols-outlined text-[18px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">{{ $i <= floor($institute->rating) ? 'star' : ($i - 0.5 <= $institute->rating ? 'star_half' : 'star_border') }}</span>
                @endfor
              </div>
              <span class="text-body-sm text-on-surface-variant tabular-nums">Based on <span id="section-review-count">{{ number_format($institute->review_count) }}</span> reviews</span>
            </div>
            <div class="md:col-span-8 flex flex-col gap-2">
              @foreach([5, 4, 3, 2, 1] as $stars)
              @php $pct = (int) ($breakdown[(string) $stars] ?? 0); @endphp
              <div class="flex items-center gap-3 text-body-sm">
                <span class="w-8 text-on-surface font-label tabular-nums">{{ $stars }} ★</span>
                <div class="flex-1 h-2 rounded-full bg-surface-container overflow-hidden"><div class="h-full {{ $stars >= 4 ? 'bg-secondary' : ($stars === 3 ? 'bg-accent' : 'bg-outline') }} rounded-full" style="width: {{ min(100, max(0, $pct)) }}%;"></div></div>
                <span class="w-10 text-right text-on-surface-variant tabular-nums">{{ $pct }}%</span>
              </div>
              @endforeach
            </div>
          </div>

          <div id="reviews-list" class="flex flex-col gap-4">
            @forelse($reviews as $rev)
            <article class="p-4 rounded-md border border-outline-variant flex flex-col gap-2.5">
              <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-3">
                  <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container font-label text-label-md flex items-center justify-center">{{ $rev->initials }}</div>
                  <div>
                    <div class="flex items-center gap-2">
                      <h3 class="font-title text-title-sm text-on-surface">{{ $rev->student_name }}</h3>
                      @if($rev->is_verified)
                      <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">Verified Student</span>
                      @endif
                    </div>
                    <p class="text-body-sm text-on-surface-variant">{{ $rev->batch_label ?: 'Student Review' }}{{ $rev->review_date_label ? ' • ' . $rev->review_date_label : '' }}</p>
                  </div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm tabular-nums">{{ number_format($rev->rating, 1) }} ★</span>
              </div>
              <p class="text-body-md text-on-surface-variant text-pretty">{{ $rev->comment }}</p>
            </article>
            @empty
            <p class="text-body-sm text-on-surface-variant">Be the first student to write a review for {{ $institute->name }}.</p>
            @endforelse
          </div>
        </section>

        <!-- K. Location & Contact Information -->
        <section id="location" class="scroll-mt-20 sm:scroll-mt-24 bg-surface-container-lowest rounded-lg border border-outline-variant p-4 sm:p-6 shadow-sm flex flex-col gap-5">
          <div class="flex flex-wrap items-center justify-between gap-4">
            @php $secLocation = $institute->sectionText('location', 'Location & Contact Information', ''); @endphp
            <h2 class="font-headline text-headline-md text-on-surface">{{ $secLocation['heading'] }}</h2>
            @if($secLocation['subtitle'])<p class="text-body-md text-on-surface-variant">{{ $secLocation['subtitle'] }}</p>@endif
            <a href="{{ $institute->map_link }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-4 py-2 rounded-md bg-primary text-on-primary font-label text-label-md hover:opacity-95">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions</span>
              <span>Get Directions</span>
            </a>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
            <div class="md:col-span-6 rounded-md border border-outline-variant bg-surface-container-low p-4 flex flex-col justify-between min-h-[210px] relative overflow-hidden">
              <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-full bg-surface-container-lowest border border-outline-variant font-label text-label-sm text-on-surface">Google Maps Preview</span>
                <span class="font-label text-label-sm text-primary">{{ collect([$institute->city, $institute->state])->filter()->implode(', ') }}</span>
              </div>
              <div class="my-auto flex flex-col items-center text-center gap-1.5 py-4">
                <div class="w-11 h-11 rounded-full bg-primary text-on-primary flex items-center justify-center shadow-sm">
                  <span class="material-symbols-outlined text-[24px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">location_on</span>
                </div>
                <span class="font-title text-title-sm text-on-surface">{{ $institute->name }}</span>
                <span class="text-body-sm text-on-surface">{{ $institute->map_area_label ?: $institute->address }}</span>
              </div>
              <div class="text-body-sm text-on-surface flex items-center justify-between border-t border-outline-variant pt-2">
                <span>{{ $institute->landmark ? 'Landmark: ' . $institute->landmark : $institute->city }}</span>
                <a href="{{ $institute->map_link }}" target="_blank" rel="noopener noreferrer" class="text-primary font-label hover:underline">Open in Maps</a>
              </div>
            </div>

            <div class="md:col-span-6 flex flex-col justify-between gap-3 text-body-md">
              @if($institute->full_location)
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">pin_drop</span>
                <div>
                  <p class="font-label text-label-md text-on-surface">Full Address</p>
                  <p class="text-body-sm text-on-surface-variant">{{ $institute->full_location }}</p>
                </div>
              </div>
              @endif
              @if($institute->phone)
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">call</span>
                <div>
                  <p class="font-label text-label-md text-on-surface">Contact Number</p>
                  <p class="text-body-sm text-on-surface-variant tabular-nums">{{ $institute->phone }}</p>
                </div>
              </div>
              @endif
              @if($institute->website)
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">language</span>
                <div>
                  <p class="font-label text-label-md text-on-surface">Website</p>
                  <p class="text-body-sm text-primary">{{ $institute->website }}</p>
                </div>
              </div>
              @endif
              @if($institute->opening_hours)
              <div class="flex items-start gap-3">
                <span class="material-symbols-outlined text-[20px] text-primary mt-0.5" aria-hidden="true">schedule</span>
                <div>
                  <p class="font-label text-label-md text-on-surface">Opening Hours</p>
                  <p class="text-body-sm text-on-surface-variant tabular-nums">{{ $institute->opening_hours }}</p>
                </div>
              </div>
              @endif
            </div>
          </div>
        </section>

      </div>

      <!-- Right Sticky Enquiry Sidebar (4 Columns) -->
      @php $enquiryCfg = $institute->enquiry_config; @endphp
      <aside id="enquiry-sidebar" class="scroll-mt-20 sm:scroll-mt-24 lg:col-span-4 lg:sticky lg:top-24 min-w-0">
        <div class="bg-surface-container-lowest rounded-lg border border-outline-variant overflow-hidden shadow-md flex flex-col">
          @if($institute->enquiry_image_url)
            <div class="w-full h-36 bg-surface-container-low overflow-hidden border-b border-outline-variant">
              <img src="{{ $institute->enquiry_image_url }}" alt="{{ $enquiryCfg['heading'] }}" class="w-full h-full object-cover">
            </div>
          @endif
          <div class="p-4 sm:p-6 flex flex-col gap-5">
            <div class="flex flex-col gap-1">
              <span class="inline-flex w-fit items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">{{ $enquiryCfg['badge_text'] }}</span>
              <h2 class="font-headline text-title-md text-on-surface pt-1">{{ $enquiryCfg['heading'] }}</h2>
              <p class="text-body-sm text-on-surface-variant">{{ $enquiryCfg['subtitle'] }}</p>
            </div>

            @include('coaching_institutes._enquiry_form', ['context' => 'sidebar'])

            <div id="desktop-enquiry-success" class="hidden p-4 rounded-md bg-secondary-container text-on-secondary-container flex items-start gap-2.5">
              <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
              <p class="text-body-sm">{{ $enquiryCfg['success_message'] }}</p>
            </div>
          </div>
        </div>
      </aside>

    </div>

    <!-- L. Similar Coaching Institutes -->
    @if($similarInstitutes->isNotEmpty())
    <section aria-label="Similar Coaching Institutes" class="flex flex-col gap-5 pt-4">
      <div>
        <h2 class="font-headline text-headline-md text-on-surface">Similar Coaching Institutes{{ $institute->city ? ' in ' . $institute->city : '' }}</h2>
        <p class="text-body-md text-on-surface-variant">Explore other verified institutes nearby.</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
        @foreach($similarInstitutes as $sim)
        <article class="bg-surface-container-lowest rounded-lg border border-outline-variant overflow-hidden shadow-sm flex flex-col justify-between h-full">
          <div>
            <img src="{{ $sim->cover_image_url }}" alt="{{ $sim->name }}" class="w-full h-40 object-cover">
            <div class="p-5 flex flex-col gap-2">
              <div class="flex items-center justify-between gap-2">
                <h3 class="font-headline text-title-lg text-on-surface">{{ $sim->name }}</h3>
                <span class="px-2 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm tabular-nums">{{ number_format($sim->rating, 1) }} ★</span>
              </div>
              <p class="text-body-sm text-on-surface-variant">{{ collect([$sim->address, $sim->city])->filter()->implode(', ') }}</p>
              <p class="text-body-sm text-on-surface-variant">{{ collect($sim->exam_tags ?? [])->implode(', ') }}</p>
            </div>
          </div>
          <div class="px-5 pb-5">
            <a href="{{ $sim->public_url }}" class="block text-center w-full py-2.5 rounded-md border border-outline-variant text-on-surface hover:bg-surface-container-low font-label text-label-md">View Profile</a>
          </div>
        </article>
        @endforeach
      </div>
    </section>
    @endif

  </main>

  <footer class="bg-surface-container-lowest border-t border-outline-variant mt-12">
    <div class="max-w-[1200px] mx-auto px-6 py-8 flex flex-wrap items-center justify-between gap-4 text-body-sm text-on-surface-variant">
      <span>© {{ date('Y') }} FindStudyRoom.com — Helping students find verified coaching &amp; study spaces.</span>
      <div class="flex items-center gap-6">
        <a href="{{ route('coaching-institute.index') }}" class="hover:text-primary">All Institutes</a>
        <a href="{{ route('about') }}" class="hover:text-primary">About FindStudyRoom</a>
        <a href="{{ route('privacy.policy') }}" class="hover:text-primary">Privacy Policy</a>
        <a href="{{ route('contact.us') }}" class="hover:text-primary">Support</a>
      </div>
    </div>
  </footer>

  <!-- Course Details Modal -->
  <div id="course-details-modal" class="hidden fixed inset-0 z-50 bg-on-surface/50 p-3 sm:p-4 items-center justify-center" role="dialog" aria-modal="true">
    <div class="w-full max-w-[500px] bg-surface-container-lowest rounded-lg border border-outline-variant shadow-xl overflow-hidden">
      <div class="px-6 py-4 bg-surface border-b border-outline-variant flex items-center justify-between gap-3">
        <div>
          <span id="cd-category" class="px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-label-sm"></span>
          <h3 id="cd-title" class="font-headline text-title-lg text-on-surface mt-1"></h3>
        </div>
        <button id="close-course-details" type="button" class="w-8 h-8 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-on-surface flex items-center justify-center">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="p-6 flex flex-col gap-4">
        <div class="grid grid-cols-3 gap-3 text-body-sm bg-surface p-3 rounded-md border border-outline-variant">
          <div><span class="text-on-surface-variant block">Duration</span><strong id="cd-duration" class="text-on-surface"></strong></div>
          <div><span class="text-on-surface-variant block">Mode</span><strong id="cd-mode" class="text-on-surface"></strong></div>
          <div><span class="text-on-surface-variant block">Fees</span><strong id="cd-fee" class="text-primary"></strong></div>
        </div>
        <p id="cd-details" class="text-body-md text-on-surface-variant leading-relaxed"></p>
        <div class="flex items-center justify-end gap-3 pt-2 border-t border-outline-variant">
          <button type="button" id="cd-close-btn" class="px-4 py-2 rounded-md border border-outline-variant text-on-surface font-label text-label-md">Close</button>
          <button type="button" id="cd-enquire-btn" class="px-5 py-2 rounded-md bg-primary text-on-primary font-label text-label-md">Enquire for This Course</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Student Enquiry Modal Form -->
  <div id="student-enquiry-modal" class="hidden fixed inset-0 z-50 bg-on-surface/50 p-3 sm:p-4 items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="desktop-modal-title">
    <div class="w-full max-w-[520px] max-h-[90vh] overflow-y-auto bg-surface-container-lowest rounded-lg border border-outline-variant shadow-xl">
      @if($institute->enquiry_image_url)
        <div class="w-full h-32 bg-surface-container-low overflow-hidden border-b border-outline-variant">
          <img src="{{ $institute->enquiry_image_url }}" alt="{{ $enquiryCfg['heading'] }}" class="w-full h-full object-cover">
        </div>
      @endif
      <div class="px-6 py-4 bg-surface border-b border-outline-variant flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <img src="{{ $institute->logo_url }}" alt="{{ $institute->name }}" class="w-10 h-10 rounded-md border border-outline-variant object-cover">
          <div>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-sm">{{ $enquiryCfg['badge_text'] }}</span>
            <h2 id="desktop-modal-title" class="font-headline text-title-lg text-on-surface mt-0.5">{{ $enquiryCfg['heading'] }}</h2>
          </div>
        </div>
        <button id="close-enquiry-modal" type="button" aria-label="Close enquiry modal" class="w-9 h-9 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-on-surface flex items-center justify-center">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
      </div>
      @include('coaching_institutes._enquiry_form', ['context' => 'modal'])
    </div>
  </div>

  <!-- Gallery Photo Lightbox Modal -->
  <div id="gallery-lightbox" class="hidden fixed inset-0 z-50 bg-on-surface/85 p-4 items-center justify-center" onclick="if(event.target===this) closeLightbox()">
    <div class="max-w-3xl w-full bg-surface-container-lowest rounded-lg overflow-hidden shadow-2xl border border-outline-variant">
      <div class="px-4 py-3 flex items-center justify-between border-b border-outline-variant">
        <h3 id="lightbox-caption" class="font-title text-title-md text-on-surface"></h3>
        <button type="button" onclick="closeLightbox()" class="w-8 h-8 rounded-full border border-outline-variant flex items-center justify-center text-on-surface-variant hover:text-on-surface">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
      </div>
      <img id="lightbox-img" src="" alt="Preview" class="w-full max-h-[75vh] object-contain bg-surface">
    </div>
  </div>

  <!-- Thank You & Suggested Institutes Popup -->
  <div id="thank-you-modal" class="hidden fixed inset-0 z-50 bg-on-surface/50 p-3 sm:p-4 items-center justify-center" role="dialog" aria-modal="true" aria-labelledby="desktop-thankyou-title">
    <div class="w-full max-w-[560px] max-h-[90vh] overflow-y-auto bg-surface-container-lowest rounded-lg border border-outline-variant shadow-xl">
      <div class="p-6 bg-surface border-b border-outline-variant flex flex-col items-center text-center gap-3 relative">
        <button id="close-thankyou-modal" type="button" aria-label="Close popup" class="absolute top-4 right-4 w-8 h-8 rounded-full border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-on-surface flex items-center justify-center">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
        <div class="w-14 h-14 rounded-full bg-secondary-container text-on-secondary-container flex items-center justify-center">
          <span class="material-symbols-outlined text-[32px]" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
        </div>
        <div class="flex flex-col gap-1">
          <h2 id="desktop-thankyou-title" class="font-headline text-headline-md text-on-surface">Thank You! Enquiry Submitted</h2>
          <p class="text-body-md text-on-surface-variant max-w-md">{{ $enquiryCfg['success_message'] }}</p>
        </div>
      </div>
      <div class="p-6 flex flex-col gap-4">
        @if($similarInstitutes->isNotEmpty())
        <h3 class="font-headline text-title-lg text-on-surface">Compare Similar Institutes{{ $institute->city ? ' in ' . $institute->city : '' }}</h3>
        <div class="flex flex-col gap-3">
          @foreach($similarInstitutes as $sim)
          <div class="p-3 rounded-md border border-outline-variant flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <img src="{{ $sim->cover_image_url }}" alt="{{ $sim->name }}" class="w-12 h-12 rounded-md object-cover shrink-0">
              <div>
                <h4 class="font-title text-title-sm text-on-surface">{{ $sim->name }} • {{ number_format($sim->rating, 1) }} ★</h4>
                <p class="text-body-sm text-on-surface-variant">{{ collect([$sim->city, collect($sim->exam_tags ?? [])->take(2)->implode(', ')])->filter()->implode(' • ') }}</p>
              </div>
            </div>
            <button type="button" data-slug="{{ $sim->slug }}" data-institute="{{ $sim->name }}" class="desktop-direct-enquire-btn px-3 py-2 rounded-md bg-primary text-on-primary hover:opacity-95 font-label text-label-md whitespace-nowrap">Enquire Now</button>
          </div>
          @endforeach
        </div>
        @endif
        <div id="desktop-direct-lead-toast" class="hidden p-3 rounded-md bg-secondary-container text-on-secondary-container text-body-sm flex items-center gap-2">
          <span class="material-symbols-outlined text-[18px] shrink-0" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">check_circle</span>
          <span id="desktop-direct-lead-text">Lead submitted directly.</span>
        </div>
        <div class="pt-2 flex items-center justify-between gap-3 border-t border-outline-variant">
          <button id="thankyou-back-btn" type="button" class="px-4 py-2.5 rounded-md border border-outline-variant text-on-surface font-label text-label-md">Back to Institute</button>
          <a href="{{ route('coaching-institute.index') }}" class="px-5 py-2.5 rounded-md bg-primary text-on-primary font-label text-label-md">Explore All Institutes</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Mobile Sticky Bottom Quick-Action Bar -->
  <div class="lg:hidden fixed bottom-0 left-0 right-0 z-40 bg-surface-container-lowest/95 backdrop-blur-md border-t border-outline-variant px-3 py-2.5 flex items-center gap-2.5 shadow-lg">
    @if($institute->phone)
    <a href="{{ $phoneHref }}" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-md border border-primary/40 bg-surface-container-lowest text-primary font-label text-label-md">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">call</span>
      <span>Call Now</span>
    </a>
    @endif
    <button type="button" onclick="openEnquiryModal()" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded-md bg-primary text-on-primary font-label text-label-md">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chat</span>
      <span>Enquire Now</span>
    </button>
  </div>

  <script>
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const enquireUrl = "{{ route('coaching-institute.enquire', $institute->slug) }}";
    const reviewUrl = "{{ route('coaching-institute.review', $institute->slug) }}";
    let lastLeadPayload = null;

    // Mobile drawer
    const mobileNavToggle = document.getElementById('mobile-nav-toggle');
    const mobileNavDrawer = document.getElementById('mobile-nav-drawer');
    const mobileNavIcon = document.getElementById('mobile-nav-icon');
    if (mobileNavToggle && mobileNavDrawer) {
      mobileNavToggle.addEventListener('click', () => {
        const isHidden = mobileNavDrawer.classList.toggle('hidden');
        mobileNavToggle.setAttribute('aria-expanded', String(!isHidden));
        if (mobileNavIcon) mobileNavIcon.textContent = isHidden ? 'menu' : 'close';
      });
      document.querySelectorAll('.mobile-nav-link').forEach((link) => {
        link.addEventListener('click', () => {
          mobileNavDrawer.classList.add('hidden');
          mobileNavToggle.setAttribute('aria-expanded', 'false');
          if (mobileNavIcon) mobileNavIcon.textContent = 'menu';
        });
      });
    }

    // Wishlist & Share
    const wishlistBtn = document.getElementById('wishlist-btn');
    const wishlistIcon = document.getElementById('wishlist-icon');
    const wishlistLabel = document.getElementById('wishlist-label');
    wishlistBtn?.addEventListener('click', () => {
      const saved = wishlistIcon.textContent.trim() === 'favorite';
      wishlistIcon.textContent = saved ? 'favorite_border' : 'favorite';
      if (wishlistLabel) wishlistLabel.textContent = saved ? 'Save to Wishlist' : 'Saved';
    });

    const shareBtn = document.getElementById('share-btn');
    const shareLabel = document.getElementById('share-label');
    shareBtn?.addEventListener('click', () => {
      navigator.clipboard?.writeText(window.location.href).catch(() => {});
      if (shareLabel) {
        shareLabel.textContent = 'Link Copied';
        setTimeout(() => { shareLabel.textContent = 'Share Profile'; }, 2000);
      }
    });

    // Read More toggle
    const readMoreBtn = document.getElementById('read-more-btn');
    const aboutMore = document.getElementById('about-more');
    const readMoreLabel = document.getElementById('read-more-label');
    const readMoreIcon = document.getElementById('read-more-icon');
    readMoreBtn?.addEventListener('click', () => {
      if (!aboutMore) return;
      const isHidden = aboutMore.classList.contains('hidden');
      aboutMore.classList.toggle('hidden');
      if (readMoreLabel) readMoreLabel.textContent = isHidden ? 'Show Less' : 'Read More';
      if (readMoreIcon) readMoreIcon.textContent = isHidden ? 'expand_less' : 'expand_more';
    });

    // Course category filter
    const filterBtns = document.querySelectorAll('.course-filter-btn');
    const courseCards = document.querySelectorAll('.course-card');
    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const filter = btn.dataset.filter;
        filterBtns.forEach((b) => {
          b.classList.remove('bg-primary', 'text-on-primary');
          b.classList.add('bg-surface-container-lowest', 'text-on-surface-variant', 'border', 'border-outline-variant');
        });
        btn.classList.add('bg-primary', 'text-on-primary');
        btn.classList.remove('bg-surface-container-lowest', 'text-on-surface-variant', 'border', 'border-outline-variant');
        courseCards.forEach((card) => {
          card.classList.toggle('hidden', !(filter === 'all' || card.dataset.category === filter));
        });
      });
    });

    document.getElementById('view-all-courses-btn')?.addEventListener('click', () => {
      document.querySelector('.course-filter-btn[data-filter="all"]')?.click();
      document.getElementById('courses-grid')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });

    // Course details modal
    const cdModal = document.getElementById('course-details-modal');
    let activeCourseTitle = '';
    function closeCourseDetailsModal() {
      cdModal?.classList.add('hidden');
      cdModal?.classList.remove('flex');
    }
    document.querySelectorAll('.course-details-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        activeCourseTitle = btn.dataset.courseTitle || '';
        document.getElementById('cd-category').textContent = btn.dataset.courseCategory || 'Course';
        document.getElementById('cd-title').textContent = activeCourseTitle;
        document.getElementById('cd-duration').textContent = btn.dataset.courseDuration || 'Flexible';
        document.getElementById('cd-mode').textContent = btn.dataset.courseMode || 'Classroom';
        document.getElementById('cd-fee').textContent = btn.dataset.courseFee || 'Enquire';
        document.getElementById('cd-details').textContent = btn.dataset.courseDetails || '';
        cdModal?.classList.remove('hidden');
        cdModal?.classList.add('flex');
      });
    });
    document.getElementById('close-course-details')?.addEventListener('click', closeCourseDetailsModal);
    document.getElementById('cd-close-btn')?.addEventListener('click', closeCourseDetailsModal);
    document.getElementById('cd-enquire-btn')?.addEventListener('click', () => {
      closeCourseDetailsModal();
      openEnquiryModal(activeCourseTitle);
    });

    // Enquiry Modals & Real DB Submissions
    const enquiryModal = document.getElementById('student-enquiry-modal');
    const thankYouModal = document.getElementById('thank-you-modal');
    const modalCourseSelect = document.getElementById('modal-course-select');
    const modalEnquiryForm = document.getElementById('modal-enquiry-form');

    function openEnquiryModal(courseName) {
      if (courseName && modalCourseSelect) {
        modalCourseSelect.value = courseName;
      }
      enquiryModal?.classList.remove('hidden');
      enquiryModal?.classList.add('flex');
    }
    function closeEnquiryModal() {
      enquiryModal?.classList.add('hidden');
      enquiryModal?.classList.remove('flex');
    }
    function openThankYouModal() {
      closeEnquiryModal();
      thankYouModal?.classList.remove('hidden');
      thankYouModal?.classList.add('flex');
    }
    function closeThankYouModal() {
      thankYouModal?.classList.add('hidden');
      thankYouModal?.classList.remove('flex');
    }

    document.querySelectorAll('.course-enquire-btn').forEach((btn) => {
      btn.addEventListener('click', () => openEnquiryModal(btn.dataset.course));
    });
    document.getElementById('hero-enquire-trigger')?.addEventListener('click', (e) => {
      e.preventDefault();
      openEnquiryModal();
    });
    document.getElementById('close-enquiry-modal')?.addEventListener('click', closeEnquiryModal);
    document.getElementById('close-thankyou-modal')?.addEventListener('click', closeThankYouModal);
    document.getElementById('thankyou-back-btn')?.addEventListener('click', closeThankYouModal);

    async function sendEnquiry(url, formDataObj) {
      const res = await fetch(url, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify(formDataObj),
      });
      if (!res.ok) throw new Error('Request failed');
      return res.json();
    }

    function extractFormPayload(formEl, source) {
      const fd = new FormData(formEl);
      const customAnswers = {};
      formEl.querySelectorAll('.custom-enquiry-field').forEach((el) => {
        const key = el.dataset.customKey || el.name;
        if (key && String(el.value || '').trim() !== '') {
          customAnswers[key] = el.value.trim();
        }
      });
      return {
        student_name: fd.get('student_name') || '',
        phone: fd.get('phone') || '',
        interested_course: fd.get('interested_course') || '',
        learning_mode: fd.get('learning_mode') || 'Offline',
        message: fd.get('message') || '',
        custom_answers: customAnswers,
        source,
      };
    }

    function openLightbox(src, title) {
      const lb = document.getElementById('gallery-lightbox');
      const img = document.getElementById('lightbox-img');
      const cap = document.getElementById('lightbox-caption');
      if (img) img.src = src;
      if (cap) cap.textContent = title || 'Gallery Preview';
      lb?.classList.remove('hidden');
      lb?.classList.add('flex');
    }
    function closeLightbox() {
      const lb = document.getElementById('gallery-lightbox');
      lb?.classList.add('hidden');
      lb?.classList.remove('flex');
    }

    modalEnquiryForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = extractFormPayload(modalEnquiryForm, 'website_modal');
      lastLeadPayload = payload;
      try {
        await sendEnquiry(enquireUrl, payload);
        modalEnquiryForm.reset();
        openThankYouModal();
      } catch (err) {
        alert('Could not submit enquiry. Please check your name and phone number.');
      }
    });

    const desktopForm = document.getElementById('desktop-enquiry-form');
    const desktopSuccess = document.getElementById('desktop-enquiry-success');
    desktopForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = extractFormPayload(desktopForm, 'website_sidebar');
      lastLeadPayload = payload;
      try {
        await sendEnquiry(enquireUrl, payload);
        desktopSuccess?.classList.remove('hidden');
        desktopForm.reset();
        openThankYouModal();
      } catch (err) {
        alert('Could not submit enquiry. Please check your name and phone number.');
      }
    });

    // Direct quick-enquire buttons inside Thank-You popup
    const dLeadToast = document.getElementById('desktop-direct-lead-toast');
    const dLeadText = document.getElementById('desktop-direct-lead-text');
    document.querySelectorAll('.desktop-direct-enquire-btn').forEach((btn) => {
      btn.addEventListener('click', async () => {
        const targetSlug = btn.dataset.slug;
        const targetName = btn.dataset.institute;
        if (targetSlug && lastLeadPayload) {
          const simUrl = "{{ url('/coaching-institute') }}/" + encodeURIComponent(targetSlug) + "/enquire";
          try {
            await sendEnquiry(simUrl, { ...lastLeadPayload, source: 'similar_popup' });
          } catch (e) {}
        }
        btn.disabled = true;
        btn.textContent = 'Enquiry Sent ✓';
        btn.classList.remove('bg-primary', 'text-on-primary', 'hover:opacity-95');
        btn.classList.add('bg-secondary-container', 'text-on-secondary-container');
        if (dLeadToast && dLeadText) {
          dLeadText.textContent = 'Lead submitted directly to ' + targetName + '.';
          dLeadToast.classList.remove('hidden');
        }
      });
    });

    // Write a Review real submission
    const writeReviewBtn = document.getElementById('write-review-btn');
    const writeReviewPanel = document.getElementById('write-review-panel');
    const closeReviewPanel = document.getElementById('close-review-panel');
    const reviewSubmitMsg = document.getElementById('review-submit-msg');
    const reviewsList = document.getElementById('reviews-list');

    writeReviewBtn?.addEventListener('click', () => writeReviewPanel?.classList.toggle('hidden'));
    closeReviewPanel?.addEventListener('click', () => writeReviewPanel?.classList.add('hidden'));

    writeReviewPanel?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const payload = {
        student_name: document.getElementById('review-name-input').value,
        batch_label: document.getElementById('review-batch-input').value,
        rating: document.getElementById('review-rating-input').value,
        comment: document.getElementById('review-text-input').value,
      };
      try {
        const data = await sendEnquiry(reviewUrl, payload);
        reviewSubmitMsg?.classList.remove('hidden');
        writeReviewPanel.reset();
        if (data.review && reviewsList) {
          const card = document.createElement('article');
          card.className = 'p-4 rounded-md border border-outline-variant flex flex-col gap-2.5';
          card.innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-2">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-primary-container text-on-primary-container font-label text-label-md flex items-center justify-center"></div>
                <div>
                  <h3 class="font-title text-title-sm text-on-surface"></h3>
                  <p class="text-body-sm text-on-surface-variant"></p>
                </div>
              </div>
              <span class="px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-label text-label-sm tabular-nums"></span>
            </div>
            <p class="text-body-md text-on-surface-variant text-pretty"></p>`;
          card.querySelector('.rounded-full').textContent = data.review.initials;
          card.querySelector('h3').textContent = data.review.student_name;
          card.querySelector('p.text-body-sm').textContent = `${data.review.batch_label} • ${data.review.review_date_label}`;
          card.querySelector('span.tabular-nums').textContent = `${data.review.rating} ★`;
          card.querySelector('p.text-body-md').textContent = data.review.comment;
          reviewsList.prepend(card);
        }
        if (data.review_count !== undefined) {
          document.getElementById('hero-review-count').textContent = Number(data.review_count).toLocaleString();
          document.getElementById('section-review-count').textContent = Number(data.review_count).toLocaleString();
        }
      } catch (err) {
        alert('Could not submit review. Please fill in your name and feedback.');
      }
    });

    // Section jump links active highlight
    const jumpLinks = document.querySelectorAll('.section-jump-link');
    function setActiveJumpLink(hash) {
      if (!hash || !hash.startsWith('#')) return;
      jumpLinks.forEach((link) => {
        const isMatch = link.getAttribute('href') === hash;
        link.classList.toggle('bg-primary-container', isMatch);
        link.classList.toggle('text-on-primary-container', isMatch);
        link.classList.toggle('text-on-surface-variant', !isMatch);
      });
    }
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener('click', (e) => {
        const targetId = anchor.getAttribute('href');
        if (!targetId || targetId === '#' || anchor.id === 'hero-enquire-trigger') return;
        const targetEl = document.querySelector(targetId);
        if (!targetEl) return;
        e.preventDefault();
        const headerEl = document.querySelector('header');
        const offset = (headerEl ? headerEl.offsetHeight : 64) + 16;
        const top = targetEl.getBoundingClientRect().top + window.pageYOffset - offset;
        window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
        history.replaceState(null, '', targetId);
        setActiveJumpLink(targetId);
      });
    });
  </script>
</body>
</html>

