@extends('master')

@php
use App\Services\ImageService;
$hasFilters = !empty($selectedState) || !empty($selectedDistrict) || request()->anyFilled(['search', 'state', 'city', 'area', 'max_budget', 'budget_tier', 'facilities', 'types', 'min_rating', 'verified']);
$selectedFacilities = (array) request('facilities', []);
$selectedTypes = (array) request('types', []);
$stateIcons = ['fort', 'account_balance', 'apartment', 'temple_hindu', 'location_city', 'domain'];
@endphp

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Poppins:wght@500;600;700&amp;family=Source+Code+Pro:wght@600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet">
<script>
  tailwind.config = {
    ...tailwind.config,
    theme: {
      ...tailwind.config.theme,
      extend: {
        ...tailwind.config.theme.extend,
        colors: {
          ...tailwind.config.theme.extend.colors,
          'primary': '#2563EB',
          'on-primary': '#FFFFFF',
          'primary-container': '#DBE1FF',
          'on-primary-container': '#00174B',
          'primary-soft': '#EEF0FF',
          'secondary': '#22C55E',
          'on-secondary': '#002109',
          'secondary-container': '#C5FFC9',
          'on-secondary-container': '#003915',
          'secondary-text': '#006E2F',
          'warning': '#F59E0B',
          'on-warning': '#2A1700',
          'warning-container': '#FFEEDE',
          'on-warning-container': '#472A00',
          'surface': '#F8FAFC',
          'on-surface': '#0F172A',
          'surface-card': '#FFFFFF',
          'on-surface-card': '#0F172A',
          'on-surface-muted': '#64748B',
          'surface-subtle': '#F1F5F9',
          'outline': '#E2E8F0',
          'outline-strong': '#CBD5E1',
        },
        borderRadius: {
          'sm': '6px',
          'DEFAULT': '8px',
          'md': '12px',
          'lg': '16px',
          'xl': '20px',
          'full': '9999px',
        },
        spacing: {
          'xs': '4px',
          'sm': '8px',
          'md': '16px',
          'lg': '24px',
          'xl': '32px',
          '2xl': '48px',
          '3xl': '64px',
        },
        fontFamily: {
          ...tailwind.config.theme.extend.fontFamily,
          'headline': ['"Poppins"', 'sans-serif'],
          'title': ['"Poppins"', 'sans-serif'],
          'label': ['"Inter"', 'sans-serif'],
          'mono': ['"Source Code Pro"', 'monospace'],
        },
        fontSize: {
          'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
          'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.25px', fontWeight: '700' }],
          'headline-lg': ['30px', { lineHeight: '38px', letterSpacing: '-0.3px', fontWeight: '700' }],
          'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.2px', fontWeight: '600' }],
          'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
          'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
          'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
          'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
          'body-sm': ['12px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
          'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
          'label-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
          'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        },
      },
    },
  };
</script>
<style>
  .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
</style>
@endpush

@section('content')
<div id="top" class="bg-surface text-on-surface font-body antialiased flex flex-col">

    <!-- Hero Section – Main Search -->
    <section class="bg-gradient-to-b from-primary-soft via-primary-soft to-surface border-b border-outline py-lg sm:py-xl">
      <div class="max-w-5xl mx-auto px-lg text-center flex flex-col items-center gap-md">
        <div class="flex flex-col items-center gap-xs max-w-3xl">
          <h1 class="font-headline text-display-lg-mobile sm:text-display-lg text-on-surface text-balance">
            @if(!empty($selectedDistrict) || !empty($selectedState))
              {{ $seo['h1'] ?? ('Best Study Libraries in ' . ($selectedDistrict->name ?? $selectedState->name)) }}
            @else
              Find Your Perfect Study Space
            @endif
          </h1>
          <p class="font-body text-body-md sm:text-body-lg text-on-surface text-pretty max-w-2xl">
            @if(!empty($selectedDistrict) || !empty($selectedState))
              {{ $seo['intro'] ?? ('Compare study libraries, fees, facilities and reviews in ' . ($selectedDistrict->name ?? $selectedState->name) . '.') }}
            @else
              Discover the best libraries and study rooms near you. Compare facilities, prices and reviews before choosing.
            @endif
          </p>
        </div>

        <!-- Large Prominent Search Component -->
        <form id="hero-search-form" method="GET" action="{{ route('libraries.all') }}" class="w-full max-w-4xl bg-surface-card border border-outline rounded-xl p-sm shadow-md flex flex-col md:flex-row items-stretch md:items-center gap-sm">
          <div class="flex-1 flex items-center gap-sm px-md py-xs">
            <span class="material-symbols-outlined text-primary text-headline-md shrink-0" aria-hidden="true">location_on</span>
            <input id="hero-search-input" type="search" name="search" value="{{ request('search') }}" aria-label="Search by city, area or pincode" placeholder="Search by city, area or pincode (e.g. Alwar, Jaipur, Mukherjee Nagar)" class="w-full border-0 bg-transparent p-0 text-on-surface font-body text-body-lg placeholder:text-on-surface-muted focus:ring-0 focus:outline-none rounded-sm">
          </div>

          <div class="flex items-center gap-sm px-sm md:px-0">
            <button id="use-location-btn" type="button" onclick="quickNearMe()" class="inline-flex items-center gap-xs px-md py-sm rounded-md bg-surface-subtle text-on-surface font-label text-label-md hover:bg-primary-soft hover:text-primary transition-colors cursor-pointer shrink-0 whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md text-primary" aria-hidden="true">my_location</span>
              <span>Near Me</span>
            </button>

            <button type="submit" class="inline-flex items-center justify-center gap-sm px-xl py-sm rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-95 transition-colors cursor-pointer shrink-0 whitespace-nowrap">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
              <span>Search</span>
            </button>
          </div>
        </form>

        <!-- Supporting Trust Metrics -->
        <div class="flex flex-wrap items-center justify-center gap-lg pt-xs">
          <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">local_library</span>
            <span class="font-label text-label-md sm:text-label-lg text-on-surface tabular-nums">{{ number_format($totalCount) }}+ Libraries Listed</span>
          </div>
          <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-primary text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">location_city</span>
            <span class="font-label text-label-md sm:text-label-lg text-on-surface">{{ $states->count() }} States Covered</span>
          </div>
          <div class="flex items-center gap-sm">
            <span class="material-symbols-outlined text-secondary-text text-title-lg" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
            <span class="font-label text-label-md sm:text-label-lg text-on-surface">Verified Study Spaces</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Explore by Location -->
    @if($states->isNotEmpty())
    <section class="max-w-7xl w-full mx-auto px-lg py-lg">
      <div class="flex items-end justify-between gap-md mb-md">
        <div>
          <h2 class="font-headline text-headline-md sm:text-headline-lg text-on-surface">Explore Libraries by Location</h2>
          <p class="font-body text-body-sm sm:text-body-md text-on-surface-muted mt-xs">Find the best study spaces in your state.</p>
        </div>
        <div class="flex items-center gap-md shrink-0">
          @if(!empty($selectedState))
          <a href="{{ route('libraries.all') }}" class="font-label text-label-md text-on-surface-muted hover:text-primary underline whitespace-nowrap">
            All India
          </a>
          @endif
          @if($states->count() > 5)
          <button id="toggle-all-states-btn" type="button" onclick="toggleAllLocations()" class="inline-flex items-center gap-xs text-primary font-label text-label-md sm:text-label-lg hover:underline shrink-0 whitespace-nowrap cursor-pointer">
            <span id="toggle-all-states-label">View All Locations ({{ $states->count() }})</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </button>
          @else
          <a href="#all-libraries" class="inline-flex items-center gap-xs text-primary font-label text-label-md sm:text-label-lg hover:underline shrink-0 whitespace-nowrap">
            <span>View All Locations</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
          @endif
        </div>
      </div>

      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-sm">
        @foreach($states as $idx => $st)
        @php $isActiveState = !empty($selectedState) && $selectedState->id === $st->id; @endphp
        <a href="{{ route('libraries.state', \Illuminate\Support\Str::slug($st->name)) }}"
           class="group {{ ($idx >= 5 && !$isActiveState) ? 'extra-location-card hidden ' : '' }}border rounded-lg px-3 py-2.5 shadow-sm hover:shadow-md hover:border-primary transition-all flex items-center justify-between gap-2 {{ $isActiveState ? 'border-primary ring-2 ring-primary/20 bg-primary-soft/40' : 'bg-surface-card border-outline' }}">
          <div class="flex items-center gap-2.5 min-w-0">
            <div class="w-9 h-9 rounded-md {{ $isActiveState ? 'bg-primary text-on-primary' : 'bg-primary-soft text-primary' }} flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $stateIcons[$idx % count($stateIcons)] }}</span>
            </div>
            <div class="min-w-0">
              <h3 class="font-headline text-body-md font-semibold text-on-surface-card truncate leading-tight">{{ $st->name }}</h3>
              <p class="font-body text-body-sm text-on-surface-muted tabular-nums leading-tight mt-0.5">{{ number_format($st->libraries_count) }} Libraries</p>
            </div>
          </div>
          <span class="material-symbols-outlined text-title-md text-primary shrink-0 group-hover:translate-x-0.5 transition-transform" aria-hidden="true">arrow_forward</span>
        </a>
        @endforeach
      </div>
    </section>
    @endif

    <!-- Popular Libraries Near You -->
    @if($popularLibraries->isNotEmpty())
    <section class="max-w-7xl w-full mx-auto px-lg py-xl">
      <div class="flex items-end justify-between gap-md mb-lg">
        <div>
          <h2 class="font-headline text-headline-lg text-on-surface">
            Popular Libraries {{ !empty($selectedDistrict) ? 'in ' . $selectedDistrict->name : (!empty($selectedState) ? 'in ' . $selectedState->name : 'Near You') }}
          </h2>
          <p class="font-body text-body-md text-on-surface-muted mt-xs">Explore student-favourite study spaces.</p>
        </div>
        <a href="#all-libraries" class="inline-flex items-center gap-xs text-primary font-label text-label-lg hover:underline shrink-0 whitespace-nowrap">
          <span>See All Popular</span>
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-md items-stretch">
        @foreach($popularLibraries as $lib)
          @include('partials.library-directory-card', ['lib' => $lib, 'badge' => 'verified'])
        @endforeach
      </div>
    </section>
    @endif

    <!-- All Libraries – Main Listing Section -->
    <section id="all-libraries" class="max-w-7xl w-full mx-auto px-lg py-2xl">
      <div class="mb-lg">
        <h2 class="font-headline text-headline-lg text-on-surface">
          @if(!empty($selectedDistrict))
            Explore Libraries in {{ $selectedDistrict->name }}, {{ $selectedState->name ?? ($selectedDistrict->state->name ?? '') }}
          @elseif(!empty($selectedState))
            Explore Libraries in {{ $selectedState->name }}
          @else
            Explore All Libraries
          @endif
        </h2>
        <p class="font-body text-body-md text-on-surface-muted mt-xs">
          @if(!empty($selectedState))
            Showing verified study libraries across {{ $cities->count() }} {{ $cities->count() === 1 ? 'city' : 'cities' }} in {{ $selectedState->name }}.
          @else
            Discover and compare study libraries across India.
          @endif
        </p>
      </div>

      <!-- Top Controls Bar -->
      <div class="bg-surface-card border border-outline rounded-lg p-md mb-lg flex flex-col lg:flex-row lg:items-center justify-between gap-md">
        <div class="flex items-center gap-md">
          <span id="results-count" class="font-headline text-title-md text-on-surface tabular-nums">{{ number_format($libraries->total()) }} Libraries Listed</span>
          @if($hasFilters)
            <span class="px-sm py-xs rounded-full bg-primary-soft text-on-primary-container font-label text-label-sm">Filtered</span>
          @endif
        </div>

        <form id="directory-controls-form" method="GET" action="{{ route('libraries.all') }}" class="flex flex-wrap items-center gap-sm">
          @foreach(request()->except(['search', 'sort', 'page']) as $k => $v)
            @if(is_array($v))
              @foreach($v as $subV)<input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">@endforeach
            @elseif($v !== null && $v !== '')
              <input type="hidden" name="{{ $k }}" value="{{ $v }}">
            @endif
          @endforeach

          <div class="relative flex items-center w-full sm:w-64">
            <span aria-hidden="true" class="material-symbols-outlined absolute left-sm text-on-surface-muted text-title-md pointer-events-none">search</span>
            <input name="search" type="search" value="{{ request('search') }}" aria-label="Search library by name or locality" placeholder="Search library name..." class="w-full pl-xl pr-md py-sm rounded-md border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:border-primary focus:outline-none">
          </div>

          <select name="sort" onchange="submitCleanControlsForm(this.form)" aria-label="Sort libraries" class="px-md py-sm rounded-md border border-outline bg-surface-card text-on-surface font-label text-label-md focus:border-primary focus:outline-none cursor-pointer">
            <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Sort: Most Popular</option>
            <option value="price-asc" {{ $sort === 'price-asc' ? 'selected' : '' }}>Price: Low to High</option>
            <option value="price-desc" {{ $sort === 'price-desc' ? 'selected' : '' }}>Price: High to Low</option>
            <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Highest Rated</option>
          </select>

          <div class="inline-flex items-center rounded-md border border-outline bg-surface-subtle p-xs">
            <button id="view-grid-btn" type="button" aria-label="Grid view" onclick="setViewMode('grid')" class="p-xs rounded bg-surface-card text-primary shadow-sm cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">grid_view</span>
            </button>
            <button id="view-list-btn" type="button" aria-label="List view" onclick="setViewMode('list')" class="p-xs rounded text-on-surface hover:text-primary cursor-pointer">
              <span class="material-symbols-outlined text-title-md" aria-hidden="true">view_list</span>
            </button>
          </div>
        </form>
      </div>

      <!-- Main Split Layout: Fixed Sidebar + 3-Column Library Grid -->
      <div class="flex flex-col lg:flex-row items-start gap-lg">

        <!-- LEFT SIDEBAR – FILTERS -->
        <aside class="w-full lg:w-[250px] shrink-0">
          <form id="directory-filter-form" method="GET" action="{{ route('libraries.all') }}" class="bg-surface-card border border-outline rounded-lg p-lg flex flex-col gap-lg">
            @if(request('search'))<input type="hidden" name="search" value="{{ request('search') }}">@endif
            @if(request('sort') && request('sort') !== 'popular')<input type="hidden" name="sort" value="{{ request('sort') }}">@endif

            <div class="flex items-center justify-between border-b border-outline pb-sm">
              <div class="flex items-center gap-xs">
                <span class="material-symbols-outlined text-primary text-title-lg" aria-hidden="true">tune</span>
                <h3 class="font-headline text-title-md text-on-surface">Filters</h3>
              </div>
              <a href="{{ route('libraries.all') }}" class="font-label text-label-md text-primary hover:underline">Reset</a>
            </div>

            <!-- Location -->
            <div class="flex flex-col gap-sm">
              <h4 class="font-label text-label-lg text-on-surface">Location</h4>
              <select id="filter-state" name="state" aria-label="Filter by State" class="w-full px-sm py-sm rounded-md border border-outline bg-surface text-on-surface font-body text-body-md focus:border-primary focus:outline-none">
                <option value="">All States</option>
                @foreach($states as $stOpt)
                  @php $isStateSelected = (!empty($selectedState) && $selectedState->id === $stOpt->id) || strcasecmp((string) request('state'), $stOpt->name) === 0; @endphp
                  <option value="{{ $stOpt->name }}" {{ $isStateSelected ? 'selected' : '' }}>{{ $stOpt->name }}</option>
                @endforeach
              </select>
              <select id="filter-city" name="city" aria-label="Filter by City" class="w-full px-sm py-sm rounded-md border border-outline bg-surface text-on-surface font-body text-body-md focus:border-primary focus:outline-none">
                <option value="">{{ !empty($selectedState) ? 'All Cities in ' . $selectedState->name : 'All Cities' }}</option>
                @foreach($cities as $cOpt)
                  <option value="{{ $cOpt->name }}" {{ strcasecmp((string) request('city'), $cOpt->name) === 0 ? 'selected' : '' }}>{{ $cOpt->name }}</option>
                @endforeach
              </select>
              <input name="area" type="text" value="{{ request('area') }}" placeholder="Area (e.g. Surya Nagar)" class="w-full px-sm py-sm rounded-md border border-outline bg-surface text-on-surface font-body text-body-md placeholder:text-on-surface-muted focus:border-primary focus:outline-none">
            </div>

            <!-- Monthly Budget -->
            <div class="flex flex-col gap-sm border-t border-outline pt-md">
              @php $sliderVal = (int) request('max_budget', 2500) ?: 2500; @endphp
              <div class="flex items-center justify-between">
                <h4 class="font-label text-label-lg text-on-surface">Monthly Budget</h4>
                <span id="budget-value-label" class="font-label text-label-sm text-primary tabular-nums">Up to ₹{{ number_format($sliderVal) }}</span>
              </div>
              <input id="budget-slider" name="max_budget" type="range" min="300" max="2500" step="100" value="{{ $sliderVal }}" class="w-full accent-primary cursor-pointer">
              <div class="flex flex-col gap-xs pt-xs">
                @foreach(['under-500' => 'Under ₹500', '500-1000' => '₹500–₹1,000', '1000-2000' => '₹1,000–₹2,000', 'above-2000' => 'Above ₹2,000'] as $tKey => $tLbl)
                <label class="flex items-center gap-sm cursor-pointer">
                  <input type="radio" name="budget_tier" value="{{ $tKey }}" {{ request('budget_tier') === $tKey ? 'checked' : '' }} class="text-primary focus:ring-primary">
                  <span class="font-body text-body-md text-on-surface-muted">{{ $tLbl }}</span>
                </label>
                @endforeach
              </div>
            </div>

            <!-- Facilities -->
            <div class="flex flex-col gap-sm border-t border-outline pt-md">
              <h4 class="font-label text-label-lg text-on-surface">Facilities</h4>
              <div class="grid grid-cols-1 gap-xs">
                @foreach(['AC', 'WiFi', 'Personal Seat', '24 Hours', 'CCTV', 'Parking', 'Drinking Water', 'Power Backup'] as $facOpt)
                <label class="flex items-center gap-sm cursor-pointer">
                  <input type="checkbox" name="facilities[]" value="{{ $facOpt }}" {{ in_array($facOpt, $selectedFacilities, true) ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                  <span class="font-body text-body-md text-on-surface-muted">{{ $facOpt }}</span>
                </label>
                @endforeach
              </div>
            </div>

            <!-- Library Type -->
            <div class="flex flex-col gap-sm border-t border-outline pt-md">
              <h4 class="font-label text-label-lg text-on-surface">Library Type</h4>
              <div class="flex flex-col gap-xs">
                @foreach(['Boys Library', 'Girls Library', 'Co-ed Library', 'Silent Study Room'] as $typeOpt)
                <label class="flex items-center gap-sm cursor-pointer">
                  <input type="checkbox" name="types[]" value="{{ $typeOpt }}" {{ in_array($typeOpt, $selectedTypes, true) ? 'checked' : '' }} class="rounded text-primary focus:ring-primary">
                  <span class="font-body text-body-md text-on-surface-muted">{{ $typeOpt }}</span>
                </label>
                @endforeach
              </div>
            </div>

            <!-- Rating -->
            <div class="flex flex-col gap-sm border-t border-outline pt-md">
              <h4 class="font-label text-label-lg text-on-surface">Rating</h4>
              <label class="flex items-center gap-sm cursor-pointer">
                <input type="radio" name="min_rating" value="4" {{ request('min_rating') === '4' ? 'checked' : '' }} class="text-primary focus:ring-primary">
                <span class="font-body text-body-md text-on-surface-muted">4+ Stars</span>
              </label>
              <label class="flex items-center gap-sm cursor-pointer">
                <input type="radio" name="min_rating" value="3" {{ request('min_rating') === '3' ? 'checked' : '' }} class="text-primary focus:ring-primary">
                <span class="font-body text-body-md text-on-surface-muted">3+ Stars</span>
              </label>
            </div>

            <!-- Verification -->
            <div class="flex items-center justify-between border-t border-outline pt-md">
              <label for="verified-only" class="flex items-center gap-xs cursor-pointer">
                <span class="material-symbols-outlined text-secondary-text text-title-md" style="font-variation-settings: 'FILL' 1;" aria-hidden="true">verified</span>
                <span class="font-label text-label-md text-on-surface">Verified Libraries Only</span>
              </label>
              <input id="verified-only" name="verified" value="1" type="checkbox" {{ request()->boolean('verified') ? 'checked' : '' }} class="rounded text-primary focus:ring-primary cursor-pointer">
            </div>

            <!-- Reset Button -->
            @if($hasFilters)
            <div class="pt-sm border-t border-outline">
              <a href="{{ route('libraries.all') }}" class="block w-full text-center py-sm px-md rounded-md border border-outline text-on-surface-muted font-label text-label-md hover:text-on-surface hover:bg-surface-subtle transition-colors">
                Reset All Filters
              </a>
            </div>
            @endif
          </form>
        </aside>

        <!-- RIGHT CONTENT AREA – LIBRARY GRID -->
        <div class="flex-1 w-full flex flex-col gap-lg">
          @if($libraries->isNotEmpty())
          <div id="library-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-md items-stretch">
            @foreach($libraries as $lib)
              @include('partials.library-directory-card', ['lib' => $lib, 'badge' => 'verified'])
            @endforeach
          </div>
          @else
          <div class="bg-surface-card border border-outline rounded-lg p-3xl text-center flex flex-col items-center gap-md">
            <div class="w-16 h-16 rounded-full bg-primary-soft text-primary flex items-center justify-center">
              <span class="material-symbols-outlined text-headline-lg" aria-hidden="true">search_off</span>
            </div>
            <h3 class="font-headline text-title-lg text-on-surface">No Libraries Match Your Filters</h3>
            <p class="font-body text-body-md text-on-surface-muted max-w-md">
              Try expanding your budget range, clearing some facility checkboxes, or searching a nearby city.
            </p>
            <a href="{{ route('libraries.all') }}" class="px-lg py-sm rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-95">
              Reset All Filters
            </a>
          </div>
          @endif

          <!-- Pagination -->
          @if($libraries->hasPages())
          <div class="pt-md border-t border-outline">
            {{ $libraries->links('pagination::tailwind') }}
          </div>
          @endif
        </div>
      </div>
    </section>

    <!-- Recently Added Libraries -->
    @if($recentLibraries->isNotEmpty())
    <section class="max-w-7xl w-full mx-auto px-lg py-xl">
      <div class="flex items-end justify-between gap-md mb-lg">
        <div>
          <h2 class="font-headline text-headline-lg text-on-surface">Recently Added Libraries</h2>
          <p class="font-body text-body-md text-on-surface-muted mt-xs">Freshly verified study rooms and reading halls added recently.</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-md items-stretch">
        @foreach($recentLibraries as $lib)
          @include('partials.library-directory-card', ['lib' => $lib, 'badge' => 'new', 'hideCall' => true])
        @endforeach
      </div>
    </section>
    @endif

    <!-- For Library Owners CTA Banner -->
    <section class="max-w-7xl w-full mx-auto px-lg py-2xl">
      <div class="rounded-xl bg-gradient-to-r from-primary to-on-primary-container p-2xl text-on-primary flex flex-col md:flex-row items-center justify-between gap-xl shadow-md">
        <div class="flex flex-col gap-sm max-w-2xl">
          <span class="inline-flex items-center gap-xs self-start px-md py-xs rounded-full bg-secondary text-on-secondary font-label text-label-sm">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">trending_up</span>
            <span>For Library Owners</span>
          </span>
          <h2 class="font-headline text-headline-lg text-on-primary">Own a Library? Get More Students.</h2>
          <p class="font-body text-body-lg text-on-primary text-pretty">
            List your library on FindStudyRoom and connect with students searching for study spaces.
          </p>
        </div>
        <a href="{{ route('offer') }}" class="inline-flex items-center justify-center gap-sm px-xl py-md rounded-md bg-secondary text-on-secondary font-label text-label-lg hover:opacity-95 transition-colors shrink-0 shadow-sm whitespace-nowrap">
          <span class="material-symbols-outlined text-title-md" aria-hidden="true">add_business</span>
          <span>List Your Library</span>
        </a>
      </div>
    </section>

    @include('partials.seo-content-section')

</div>

<script>
  function setViewMode(mode) {
    const grid = document.getElementById('library-grid');
    const gridBtn = document.getElementById('view-grid-btn');
    const listBtn = document.getElementById('view-list-btn');
    if (!grid) return;

    if (mode === 'list') {
      grid.className = 'grid grid-cols-1 gap-md';
      grid.querySelectorAll('.lib-dir-card').forEach(el => {
        el.classList.remove('flex-col');
        el.classList.add('md:flex-row');
      });
      grid.querySelectorAll('.lib-dir-media').forEach(el => {
        el.classList.remove('h-32');
        el.classList.add('md:w-56', 'h-40', 'md:h-auto');
      });
      listBtn.className = 'p-xs rounded bg-surface-card text-primary shadow-sm cursor-pointer';
      gridBtn.className = 'p-xs rounded text-on-surface hover:text-primary cursor-pointer';
    } else {
      grid.className = 'grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-md items-stretch';
      grid.querySelectorAll('.lib-dir-card').forEach(el => {
        el.classList.remove('md:flex-row');
        el.classList.add('flex-col');
      });
      grid.querySelectorAll('.lib-dir-media').forEach(el => {
        el.classList.remove('md:w-56', 'h-40', 'md:h-auto');
        el.classList.add('h-32');
      });
      gridBtn.className = 'p-xs rounded bg-surface-card text-primary shadow-sm cursor-pointer';
      listBtn.className = 'p-xs rounded text-on-surface hover:text-primary cursor-pointer';
    }
  }

  function quickNearMe() {
    const input = document.getElementById('hero-search-input');
    if (input) {
      input.value = 'Alwar';
      input.form?.submit();
    }
  }

  function toggleAllLocations() {
    const extras = document.querySelectorAll('.extra-location-card');
    const lbl = document.getElementById('toggle-all-states-label');
    if (!extras.length) return;
    const isHidden = extras[0].classList.contains('hidden');
    extras.forEach(el => el.classList.toggle('hidden', !isHidden));
    if (lbl) {
      lbl.textContent = isHidden ? 'Show Top 5 Locations' : `View All Locations ({{ $states->count() }})`;
    }
  }

  document.getElementById('budget-slider')?.addEventListener('input', (e) => {
    const lbl = document.getElementById('budget-value-label');
    if (lbl) lbl.textContent = 'Up to ₹' + parseInt(e.target.value, 10).toLocaleString('en-IN');
  });

  (function () {
    const citiesByState = @json($citiesByState ?? []);
    const allLibrariesUrl = @json(route('libraries.all'));
    const allCities = @json(($allCities ?? $cities)->pluck('name')->values());
    const stateSelect = document.getElementById('filter-state');
    const citySelect = document.getElementById('filter-city');
    const filterForm = document.getElementById('directory-filter-form');
    const controlsForm = document.getElementById('directory-controls-form');
    const heroForm = document.getElementById('hero-search-form');

    function navigateCleanForm(form, keepScroll) {
      const fd = new FormData(form);
      const params = new URLSearchParams();

      for (const [k, raw] of fd.entries()) {
        const v = (raw || '').toString().trim();
        if (!v) continue;
        if (k === 'max_budget' && parseInt(v, 10) >= 2500) continue;
        if (k === 'sort' && v === 'popular') continue;
        params.append(k, v);
      }

      if (keepScroll) {
        try { sessionStorage.setItem('fsr_scroll_all_libs', '1'); } catch (e) {}
      }

      const qs = params.toString();
      window.location.href = allLibrariesUrl + (qs ? '?' + qs : '');
    }

    try {
      if (sessionStorage.getItem('fsr_scroll_all_libs') === '1') {
        sessionStorage.removeItem('fsr_scroll_all_libs');
        document.getElementById('all-libraries')?.scrollIntoView({ behavior: 'auto', block: 'start' });
      }
    } catch (e) {}

    window.submitCleanControlsForm = function (form) {
      navigateCleanForm(form, true);
    };

    filterForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      navigateCleanForm(filterForm, true);
    });

    controlsForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      navigateCleanForm(controlsForm, true);
    });

    heroForm?.addEventListener('submit', (e) => {
      e.preventDefault();
      navigateCleanForm(heroForm, true);
    });

    if (filterForm) {
      let areaTimer = null;

      filterForm.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((el) => {
        el.addEventListener('change', () => navigateCleanForm(filterForm, true));
      });

      citySelect?.addEventListener('change', () => navigateCleanForm(filterForm, true));

      document.getElementById('budget-slider')?.addEventListener('change', () => {
        navigateCleanForm(filterForm, true);
      });

      const areaInput = filterForm.querySelector('input[name="area"]');
      areaInput?.addEventListener('input', () => {
        clearTimeout(areaTimer);
        areaTimer = setTimeout(() => navigateCleanForm(filterForm, true), 600);
      });
      areaInput?.addEventListener('change', () => {
        clearTimeout(areaTimer);
        navigateCleanForm(filterForm, true);
      });
    }

    if (stateSelect && citySelect) {
      stateSelect.addEventListener('change', () => {
        const selectedState = stateSelect.value.trim();
        const prevCity = citySelect.value.trim().toLowerCase();
        const list = selectedState ? (citiesByState[selectedState] || []) : allCities;

        citySelect.innerHTML = '';
        const defOpt = document.createElement('option');
        defOpt.value = '';
        defOpt.textContent = selectedState ? `All Cities in ${selectedState}` : 'All Cities';
        citySelect.appendChild(defOpt);

        list.forEach((cityName) => {
          const opt = document.createElement('option');
          opt.value = cityName;
          opt.textContent = cityName;
          if (prevCity && cityName.toLowerCase() === prevCity) {
            opt.selected = true;
          }
          citySelect.appendChild(opt);
        });

        navigateCleanForm(filterForm, true);
      });
    }
  })();
</script>
@endsection
