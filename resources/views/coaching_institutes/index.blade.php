@extends('master')

@php
    $seo = [
        'title' => $cityClean
            ? "Best Coaching & Schools in {$cityClean} | FindStudyRoom"
            : 'Find the Right Coaching for Your Goals | FindStudyRoom',
        'description' => $cityClean
            ? "Compare top coaching institutes & schools in {$cityClean} for UPSC, SSC, Banking, NEET, JEE, and school boards. View fees, faculty, reviews, and book free counselling."
            : 'Explore coaching institutes, compare courses, transparent fees, verified faculty, and connect directly with educators near you on FindStudyRoom.',
        'canonical' => $canonical,
        'meta_robots' => 'index, follow',
    ];
    $hasActiveFilters = request()->anyFilled(['search', 'city', 'cities', 'category', 'categories', 'verified', 'mode', 'fee_range']);
@endphp

@push('head')
<style>
    .discovery-card {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .discovery-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 34px -12px rgba(15, 23, 42, 0.12);
        border-color: rgba(13, 148, 136, 0.4);
    }
    .pill-scroll::-webkit-scrollbar { display: none; }
    .pill-scroll { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
<div class="bg-[#F8FAFC] min-h-screen pb-16">

    <!-- 1. HERO HEADER WITH BACKGROUND IMAGE -->
    <section class="relative overflow-hidden bg-slate-900 text-white border-b border-slate-800 py-12 sm:py-16">
        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&amp;w=1800&amp;auto=format&amp;fit=crop"
             alt="Coaching Institute Classroom"
             class="absolute inset-0 w-full h-full object-cover object-center opacity-45"
             onerror="this.style.display='none'">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950/90 via-slate-900/80 to-teal-950/85"></div>
        <div class="absolute -top-24 -left-24 w-80 h-80 bg-teal-500/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-80 h-80 bg-emerald-500/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto text-center">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-500/20 border border-teal-400/35 text-teal-200 text-xs font-bold uppercase tracking-wider backdrop-blur-md mb-4">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Coaching &amp; Schools Directory
                </span>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-white tracking-tight leading-tight drop-shadow-sm">
                    {{ $cityClean ? "Find the Right Coaching in {$cityClean}" : 'Find the Right Coaching for Your Goals' }}
                </h1>
                <p class="text-sm sm:text-base text-slate-200 mt-3 leading-relaxed max-w-xl mx-auto">
                    Explore coaching institutes, compare courses, and connect directly with educators near you.
                </p>
            </div>

            {{--
            <!-- Dual-Field Search Bar -->
            <form method="GET" action="{{ route('coaching-institute.index') }}" class="mt-6 max-w-4xl mx-auto">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-[0_8px_30px_-8px_rgba(15,23,42,0.08)] p-2 flex flex-col md:flex-row items-stretch md:items-center gap-2">
                    <!-- City / Locality Field -->
                    <div class="flex-1 flex items-center gap-3 px-3.5 py-2 md:border-r border-slate-200 min-w-0">
                        <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <label for="heroCitySelect" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">City / Locality</label>
                            <select id="heroCitySelect" name="city" class="w-full bg-transparent text-sm font-semibold text-slate-800 focus:outline-none truncate">
                                <option value="">All Cities &amp; Hubs</option>
                                @foreach($cities as $c)
                                    <option value="{{ $c }}" {{ request('city') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Target Exam / Stream Search Field -->
                    <div class="flex-[1.3] flex items-center gap-3 px-3.5 py-2 min-w-0">
                        <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                        <div class="flex-1 min-w-0">
                            <label for="heroSearchInput" class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Target Exam or Institute</label>
                            <input id="heroSearchInput" type="text" name="search" value="{{ request('search') }}" placeholder="NEET UG, UPSC CSE, SSC CGL, or academy name..." class="w-full bg-transparent text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none">
                        </div>
                    </div>

                    <!-- Submit CTA -->
                    <button type="submit" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-[#0F766E] hover:bg-[#0D5F59] text-white text-sm font-bold shadow-sm transition shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Find Coaching</span>
                    </button>
                </div>
            </form>

            <!-- Horizontal Category Pill Bar -->
            <div class="mt-6 flex items-center justify-start md:justify-center gap-2 overflow-x-auto pill-scroll pb-1">
                <a href="{{ route('coaching-institute.index') }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition {{ empty($selectedCategories) && !request('category') ? 'bg-[#0F766E] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-teal-500 hover:text-teal-700' }}">
                    All Categories
                </a>
                @foreach($categories as $pillCat)
                    @php $pillActive = request('category') === $pillCat || in_array($pillCat, $selectedCategories, true); @endphp
                    <a href="{{ route('coaching-institute.index', array_merge(request()->except(['category', 'categories', 'page']), ['category' => $pillCat])) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition {{ $pillActive ? 'bg-[#0F766E] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-teal-500 hover:text-teal-700' }}">
                        {{ $pillCat }}
                    </a>
                @endforeach
            </div>
            --}}
        </div>
    </section>

    <!-- 2. TWO-COLUMN DISCOVERY WORKSPACE -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-start">

            <!-- LEFT SIDEBAR FILTERS (3 Columns) -->
            <aside class="lg:col-span-3">
                <form id="sidebarFilterForm" method="GET" action="{{ route('coaching-institute.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-5 lg:sticky lg:top-20">
                    @if(request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <div class="flex items-center justify-between border-b border-slate-100 pb-3.5">
                        <div class="flex items-center gap-2 font-display font-bold text-slate-900 text-base">
                            <svg class="w-4 h-4 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span>Filters</span>
                        </div>
                        @if($hasActiveFilters)
                            <a href="{{ route('coaching-institute.index') }}" class="text-xs font-semibold text-teal-700 hover:underline">Reset All</a>
                        @endif
                    </div>

                    <!-- Verified Only Toggle -->
                    <label class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200/70 cursor-pointer">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-700">
                            <span class="w-4 h-4 rounded-full bg-emerald-500 text-white inline-flex items-center justify-center text-[10px]">✓</span>
                            Verified Only
                        </span>
                        <input type="checkbox" name="verified" value="1" {{ request()->boolean('verified') ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-teal-700 rounded cursor-pointer">
                    </label>

                    <!-- Popular Education Hubs -->
                    @if($cities->isNotEmpty())
                    <div class="space-y-2.5 border-b border-slate-100 pb-4">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Popular Education Hubs</div>
                        <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                            @foreach($cities as $c)
                                <label class="flex items-center gap-2.5 text-xs text-slate-700 font-medium cursor-pointer hover:text-slate-900">
                                    <input type="checkbox" name="cities[]" value="{{ $c }}" {{ in_array($c, $selectedCities, true) ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-teal-700 rounded border-slate-300 cursor-pointer">
                                    <span>{{ $c }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Exam Stream Checkboxes -->
                    @if($categories->isNotEmpty())
                    <div class="space-y-2.5 border-b border-slate-100 pb-4">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Exam Stream</div>
                        <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                            @foreach($categories as $cat)
                                <label class="flex items-center gap-2.5 text-xs text-slate-700 font-medium cursor-pointer hover:text-slate-900">
                                    <input type="checkbox" name="categories[]" value="{{ $cat }}" {{ in_array($cat, $selectedCategories, true) ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-teal-700 rounded border-slate-300 cursor-pointer">
                                    <span>{{ $cat }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Classroom Delivery Segmented Buttons -->
                    <div class="space-y-2.5 border-b border-slate-100 pb-4">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Classroom Delivery</div>
                        <div class="grid grid-cols-3 gap-1.5 bg-slate-100 p-1 rounded-xl">
                            @foreach(['all' => 'All', 'Offline' => 'Offline', 'Hybrid' => 'Hybrid'] as $mVal => $mLbl)
                                @php $isModeActive = ($mode ?: 'all') === $mVal; @endphp
                                <button type="submit" name="mode" value="{{ $mVal }}"
                                    class="py-1.5 px-2 rounded-lg text-xs font-semibold transition cursor-pointer {{ $isModeActive ? 'bg-[#0F766E] text-white shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                    {{ $mLbl }}
                                </button>
                            @endforeach
                        </div>
                        @if($mode !== '' && $mode !== 'all')
                            <input type="hidden" name="mode" value="{{ $mode }}">
                        @endif
                    </div>

                    <!-- Annual Fee Range -->
                    <div class="space-y-2.5">
                        <div class="text-[11px] font-extrabold uppercase tracking-wider text-slate-400">Course Fee Range</div>
                        <div class="space-y-2">
                            @foreach([
                                'all' => 'All Fee Ranges',
                                'under_25k' => 'Under ₹25,000',
                                '25k_60k' => '₹25k – ₹60k',
                                '60k_120k' => '₹60k – ₹1.2 Lakh',
                                'above_120k' => '₹1.2 Lakh+',
                            ] as $fVal => $fLbl)
                                <label class="flex items-center gap-2.5 text-xs text-slate-700 font-medium cursor-pointer hover:text-slate-900">
                                    <input type="radio" name="fee_range" value="{{ $fVal }}" {{ ($feeRange ?: 'all') === $fVal ? 'checked' : '' }} onchange="this.form.submit()" class="w-4 h-4 accent-teal-700 cursor-pointer">
                                    <span>{{ $fLbl }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </form>
            </aside>

            <!-- RIGHT RESULTS AREA (9 Columns) -->
            <div class="lg:col-span-9 space-y-5">
                <!-- Results Header & Sort -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900">
                            Showing {{ number_format($institutes->total()) }} Verified {{ $institutes->total() === 1 ? 'Institute' : 'Institutes' }}
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                            Top recommendations{{ $cityClean ? " in {$cityClean}" : ' across major study hubs' }}
                        </p>
                    </div>

                    <form method="GET" action="{{ route('coaching-institute.index') }}" class="flex items-center gap-2">
                        @foreach(request()->except(['sort', 'page']) as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $subV)
                                    <input type="hidden" name="{{ $k }}[]" value="{{ $subV }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="sortSelect" class="text-xs font-medium text-slate-500 whitespace-nowrap">Sort by:</label>
                        <select id="sortSelect" name="sort" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-800 shadow-sm focus:outline-none focus:border-teal-600 cursor-pointer">
                            <option value="rating" {{ $sort === 'rating' ? 'selected' : '' }}>Highest Rated (Reviews)</option>
                            <option value="reviews" {{ $sort === 'reviews' ? 'selected' : '' }}>Most Reviewed</option>
                            <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Name (A – Z)</option>
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Recently Added</option>
                        </select>
                    </form>
                </div>

                <!-- 2-Column Institute Cards Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @forelse($institutes as $inst)
                        @php
                            $tags = is_array($inst->exam_tags) ? $inst->exam_tags : [];
                            $courses = is_array($inst->courses) ? $inst->courses : [];
                            $startingFee = $courses[0]['fee_label'] ?? 'Free Counselling';
                            $modeBadge = $courses[0]['mode'] ?? 'Offline & Hybrid';
                            $courseOptions = array_values(array_filter(array_map(fn ($c) => $c['title'] ?? '', $courses)));
                        @endphp
                        <article class="discovery-card bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col justify-between">
                            <div>
                                <!-- Cover Banner -->
                                <a href="{{ $inst->public_url }}" class="relative block h-48 bg-slate-100 overflow-hidden">
                                    <img src="{{ $inst->cover_image_url }}"
                                         alt="{{ $inst->name }}"
                                         onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&amp;w=1200&amp;auto=format&amp;fit=crop';"
                                         class="w-full h-full object-cover"
                                         loading="lazy">
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 via-transparent to-transparent"></div>

                                    @if($inst->is_verified)
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white/95 backdrop-blur-sm text-emerald-700 text-[11px] font-bold shadow-sm">
                                        <span class="w-4 h-4 rounded-full bg-emerald-500 text-white inline-flex items-center justify-center text-[9px]">✓</span>
                                        Verified Partner
                                    </span>
                                    @endif

                                    <span class="absolute bottom-3 right-3 px-2.5 py-1 rounded-lg bg-slate-900/80 backdrop-blur-sm text-white text-[11px] font-semibold">
                                        {{ $modeBadge }}
                                    </span>
                                </a>

                                <!-- Card Details -->
                                <div class="p-5 space-y-3">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <span class="text-slate-500 truncate flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            </svg>
                                            {{ collect([$inst->address, $inst->city])->filter()->implode(', ') }}
                                        </span>
                                        <span class="font-bold text-slate-800 whitespace-nowrap shrink-0">
                                            <span class="text-amber-500">★</span> {{ number_format($inst->rating, 1) }}
                                            <span class="text-slate-400 font-normal">({{ number_format($inst->review_count) }})</span>
                                        </span>
                                    </div>

                                    <a href="{{ $inst->public_url }}" class="block group">
                                        <h3 class="font-display text-lg font-bold text-slate-900 group-hover:text-teal-700 transition leading-snug">
                                            {{ $inst->name }}
                                        </h3>
                                    </a>

                                    <!-- Exam / Course Chips -->
                                    @if(count($tags) > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(array_slice($tags, 0, 3) as $tag)
                                            <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">
                                                {{ $tag }}
                                            </span>
                                        @endforeach
                                    </div>
                                    @endif

                                    <!-- Starting Fee Strip -->
                                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                        <span class="text-slate-500 font-medium">Starting Fee</span>
                                        <span class="font-display font-extrabold text-sm text-emerald-700">
                                            {{ $startingFee }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Card Action Buttons -->
                            <div class="px-5 pb-5 grid grid-cols-2 gap-2.5">
                                <a href="{{ $inst->public_url }}" class="inline-flex items-center justify-center py-2.5 px-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-800 text-xs font-bold transition">
                                    View Details
                                </a>
                                <button type="button"
                                    onclick='openQuickEnquire(@json(["name" => $inst->name, "slug" => $inst->slug, "courses" => $courseOptions]))'
                                    class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#0F766E] hover:bg-[#0D5F59] text-white text-xs font-bold transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/>
                                    </svg>
                                    <span>Enquire</span>
                                </button>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center space-y-3">
                            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center mx-auto text-2xl">🎓</div>
                            <h3 class="font-display text-lg font-bold text-slate-900">No Matching Institutes Found</h3>
                            <p class="text-sm text-slate-500 max-w-md mx-auto">Try clearing one or more filters or searching another city or exam stream.</p>
                            <a href="{{ route('coaching-institute.index') }}" class="inline-flex items-center px-5 py-2.5 rounded-xl bg-[#0F766E] text-white text-xs font-bold">Reset All Filters</a>
                        </div>
                    @endforelse
                </div>

                <!-- Pagination -->
                @if($institutes->hasPages())
                    <div class="pt-4">
                        {{ $institutes->links('pagination::tailwind') }}
                    </div>
                @endif
            </div>
        </div>
    </section>
</div>

<!-- Quick Enquire Modal -->
<div id="quickEnquireModal" class="hidden fixed inset-0 z-[99999] bg-slate-950/60 backdrop-blur-sm p-4 items-center justify-center" onclick="if(event.target===this) closeQuickEnquire()">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-700">Free Counselling</span>
                <h3 id="qeTitle" class="font-display text-lg font-bold text-slate-900">Enquire Now</h3>
            </div>
            <button type="button" onclick="closeQuickEnquire()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center cursor-pointer">✕</button>
        </div>
        <form id="qeForm" class="p-6 space-y-4">
            <input type="hidden" id="qeSlug">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Student Name *</label>
                <input type="text" id="qeName" required placeholder="Enter your full name" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mobile Number *</label>
                <input type="tel" id="qePhone" required placeholder="10-digit mobile number" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Interested Course</label>
                <select id="qeCourse" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:outline-none focus:border-teal-600"></select>
            </div>
            <div id="qeSuccess" class="hidden p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold"></div>
            <button type="submit" id="qeSubmitBtn" class="w-full py-3 rounded-xl bg-[#0F766E] hover:bg-[#0D5F59] text-white text-sm font-bold cursor-pointer">Submit Enquiry</button>
        </form>
    </div>
</div>

<script>
    const qeModal = document.getElementById('quickEnquireModal');
    const qeForm = document.getElementById('qeForm');
    const qeSuccess = document.getElementById('qeSuccess');

    function openQuickEnquire(inst) {
        if (qeModal && qeModal.parentElement !== document.body) {
            document.body.appendChild(qeModal);
        }
        document.getElementById('qeTitle').textContent = inst.name || 'Enquire Now';
        document.getElementById('qeSlug').value = inst.slug || '';
        const sel = document.getElementById('qeCourse');
        sel.innerHTML = '<option value="">General Counselling</option>';
        (inst.courses || []).forEach((c) => {
            if (!c) return;
            const opt = document.createElement('option');
            opt.value = c;
            opt.textContent = c;
            sel.appendChild(opt);
        });
        qeSuccess.classList.add('hidden');
        qeModal.classList.remove('hidden');
        qeModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeQuickEnquire() {
        qeModal.classList.add('hidden');
        qeModal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && qeModal && !qeModal.classList.contains('hidden')) {
            closeQuickEnquire();
        }
    });

    qeForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const slug = document.getElementById('qeSlug').value;
        if (!slug) return;
        const btn = document.getElementById('qeSubmitBtn');
        btn.disabled = true;
        btn.textContent = 'Submitting...';
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || "{{ csrf_token() }}";
            const res = await fetch("{{ url('/coaching-institute') }}/" + encodeURIComponent(slug) + "/enquire", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    student_name: document.getElementById('qeName').value,
                    phone: document.getElementById('qePhone').value,
                    interested_course: document.getElementById('qeCourse').value,
                    learning_mode: 'Offline',
                    source: 'directory_card',
                }),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Error');
            if (window.trackGoogleAdsConversion) window.trackGoogleAdsConversion();
            qeSuccess.textContent = data.message || 'Thank you! Enquiry submitted.';
            qeSuccess.classList.remove('hidden');
            qeForm.reset();
        } catch (err) {
            alert('Please enter a valid name and 10-digit mobile number.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Submit Enquiry';
        }
    });
</script>
@endsection
