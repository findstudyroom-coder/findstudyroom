@extends('master')

@php
    $coaching = $coaching ?? \App\Models\Coaching::first() ?? new \App\Models\Coaching();
    $cName = $coaching?->coaching_name ?: 'The Movement';
    $cType = $coaching?->coaching_type;
    $cCity = $coaching?->city;
    $rawPhone = $coaching?->whatsapp_number ?: $coaching?->mobile_number;
    $cPhone = $rawPhone ? preg_replace('/[^0-9]/', '', $rawPhone) : null;
    $cAddress = $coaching?->full_address ?: ($coaching?->area_locality ? trim($coaching->area_locality . ($cCity ? ', ' . $cCity : ''), ', ') : $cCity);
@endphp

@section('title', trim($cName . ($cType ? ' — ' . $cType : '') . ($cCity ? ' | ' . $cCity : '')))
@section('meta_description', $coaching?->short_description ?: ($coaching?->description ?: $cName))

@push('head')
<style>
    .glass-panel {
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.85);
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.025);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .glass-panel:hover {
        border-color: rgba(59, 130, 246, 0.35);
        box-shadow: 0 20px 40px -10px rgba(37, 99, 235, 0.08), 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        transform: translateY(-2px);
    }
    .schedule-row:hover td {
        background-color: rgba(239, 246, 255, 0.5);
    }
    .no-scrollbar::-webkit-scrollbar {
        display: none;
    }
    .no-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    .cursor-grab {
        cursor: grab;
    }
    .cursor-grabbing {
        cursor: grabbing;
    }
</style>
@endpush

@section('content')
<div class="text-slate-800 antialiased min-h-screen pb-20 bg-slate-50/50">

    <!-- HERO & TOP GRID SECTION (BACKGROUND IMAGE AT 0.8 OPACITY ONLY BEHIND THIS GRID) -->
    <div class="relative overflow-hidden border-b border-slate-200/90">
        
        <!-- Background Image Layer (Opacity 0.8) - Only behind this top grid -->
        <div class="absolute inset-0 pointer-events-none z-0 overflow-hidden" aria-hidden="true">
            <img 
                src="{{ $coaching?->cover_image_url ?? 'https://images.unsplash.com/photo-1545205597-3d9d02c29597?auto=format&fit=crop&w=2400&q=85' }}" 
                alt="{{ $cName }}" 
                title="{{ $cName }}"
                class="w-full h-full object-cover object-center"
                style="opacity: 0.8;"
            >
            <!-- Soft subtle tint so white cards float with maximum contrast and elegance -->
            <div class="absolute inset-0 bg-gradient-to-b from-white/40 via-white/20 to-white/50 backdrop-blur-[0.5px]"></div>
        </div>

        <!-- Relative Content Layer for Hero & Top Grid (z-10) -->
        <div class="relative z-10">

            <!-- Sub-Navbar / Breadcrumb & Status Ribbon -->
            <div class="bg-white/90 backdrop-blur-xl border-b border-slate-200/80 shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3.5 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-2 text-slate-500">
                        <a href="{{ url('/') }}" class="hover:text-blue-600 transition font-medium">Home</a>
                        <span class="text-slate-300">/</span>
                        <a href="{{ route('sports-hobby') }}" class="hover:text-blue-600 transition font-medium">Fitness &amp; Martial Arts</a>
                        @if($cCity)
                            <span class="text-slate-300">/</span>
                            <a href="{{ route('libraries.district', \Illuminate\Support\Str::slug($cCity)) }}" class="hover:text-blue-600 transition font-medium">{{ $cCity }}</a>
                        @endif
                        <span class="text-slate-300">/</span>
                        <span class="text-slate-900 font-bold">{{ $cName }}</span>
                    </div>
                    
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-mono text-[11px] font-bold tracking-wider shadow-sm">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        LIVE SCHEDULE OPEN
                    </div>
                </div>
            </div>

            <!-- Top Grid Container -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

            <!-- 1. HERO TITLE & METADATA SECTION (Exact Stitch Layout - No Top Images) -->
            <section id="overview" class="space-y-4">
                <!-- Badges line -->
                <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-blue-50/95 border border-blue-200 text-blue-700 uppercase tracking-wider text-[11px] font-bold shadow-sm">
                        <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                        VERIFIED FACILITY
                    </span>
                    @if($cType)
                        <span class="inline-flex items-center px-3.5 py-1 rounded-full bg-white/95 border border-slate-200 text-slate-700 uppercase tracking-wider text-[11px] font-bold shadow-sm">
                            {{ strtoupper($cType) }}
                        </span>
                    @endif
                    <div class="flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/95 border border-amber-200 text-amber-800 text-[11px] font-semibold shadow-sm">
                        <span class="text-amber-500 font-bold">★★★★★</span>
                        <span class="font-bold text-slate-900">4.9</span>
                        <span class="text-slate-500">(148 reviews)</span>
                    </div>
                </div>

                <!-- Title & Quick Actions Row -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-4 border-b border-slate-200/80">
                    <div>
                        <h1 class="font-display text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight">
                            {{ $cName }}
                        </h1>
                        @if($cAddress || $coaching?->mode)
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 text-sm text-slate-600 mt-2.5">
                                @if($cAddress)
                                    <span class="flex items-center gap-1.5 text-slate-800 font-semibold">
                                        <svg class="w-4 h-4 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        {{ $cAddress }}
                                    </span>
                                @endif
                                @if($coaching?->mode)
                                    @if($cAddress)<span class="text-slate-300 hidden sm:inline">•</span>@endif
                                    <span class="font-medium">{{ $coaching->mode }}</span>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Right Action Buttons -->
                    <div class="flex items-center gap-3 flex-wrap">
                        <button onclick="navigator.clipboard.writeText(window.location.href); alert('Link copied to clipboard!');" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/95 hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 hover:text-slate-900 transition shadow-sm hover:shadow">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                            </svg>
                            Share
                        </button>
                        
                        <button onclick="this.classList.toggle('text-rose-600'); this.classList.toggle('bg-rose-50');" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/95 hover:bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-700 hover:text-slate-900 transition shadow-sm hover:shadow">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                            Save
                        </button>

                        @if($cPhone)
                            <a href="https://wa.me/{{ $cPhone }}?text={{ urlencode('Hello Sensei, I am inquiring about ' . $cName . '.') }}" target="_blank" class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition shadow-md hover:shadow-lg">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.861.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086.159.058 1.011.477 1.184.564.173.086.289.13.332.202.043.072.043.419-.101.824z"/>
                                </svg>
                                Chat with Sensei
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            <!-- 2. TWO-COLUMN: OVERVIEW & TRIAL BOOKING CARD (Dynamic) -->
            @php
                $overviewTitle = trim((string)($coaching?->overview_title ?? ''));
                $overviewDesc = trim((string)($coaching?->description ?: ($coaching?->short_description ?? '')));
                $overviewMetrics = \App\Models\Coaching::normalizeOverviewMetrics($coaching?->overview_metrics ?? []);
                $hasOverviewContent = $overviewTitle !== '' || $overviewDesc !== '' || count($overviewMetrics) > 0;
                $metricThemes = [
                    ['box' => 'from-blue-50/80 to-blue-50/30 border-blue-100/90 hover:border-blue-300', 'val' => 'text-blue-600'],
                    ['box' => 'from-teal-50/80 to-teal-50/30 border-teal-100/90 hover:border-teal-300', 'val' => 'text-teal-700'],
                    ['box' => 'from-emerald-50/80 to-emerald-50/30 border-emerald-100/90 hover:border-emerald-300', 'val' => 'text-emerald-600'],
                    ['box' => 'from-purple-50/80 to-purple-50/30 border-purple-100/90 hover:border-purple-300', 'val' => 'text-purple-600'],
                ];
            @endphp
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                @if($hasOverviewContent)
                <!-- LEFT 7 COLS: Institutional Overview -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="glass-panel rounded-3xl p-7 sm:p-9 space-y-6">
                        <div class="flex items-center gap-2 text-[10px] font-extrabold uppercase tracking-widest text-blue-600">
                            <span class="w-2 h-2 rounded-full bg-blue-600"></span>
                            INSTITUTIONAL OVERVIEW
                        </div>

                        @if($overviewTitle !== '')
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                                {{ $overviewTitle }}
                            </h2>
                        @endif

                        @if($overviewDesc !== '')
                            <div class="space-y-4 text-slate-600 text-sm leading-relaxed">
                                <p class="border-l-2 border-blue-500 pl-4 text-slate-700 font-medium">
                                    {!! nl2br(e($overviewDesc)) !!}
                                </p>
                            </div>
                        @endif

                        @if(count($overviewMetrics) > 0)
                            <!-- Dynamic Metric Cards -->
                            <div class="grid grid-cols-2 sm:grid-cols-{{ min(4, max(2, count($overviewMetrics))) }} gap-3.5 pt-6 border-t border-slate-100">
                                @foreach($overviewMetrics as $mIdx => $metric)
                                    @php $mTheme = $metricThemes[$mIdx % count($metricThemes)]; @endphp
                                    <div class="p-4 bg-gradient-to-b {{ $mTheme['box'] }} rounded-2xl border transition shadow-sm">
                                        @if(!empty($metric['value']))
                                            <div class="text-2xl sm:text-3xl font-extrabold {{ $mTheme['val'] }} font-display">{{ $metric['value'] }}</div>
                                        @endif
                                        @if(!empty($metric['label']))
                                            <div class="text-[10px] font-bold text-slate-800 uppercase tracking-wider mt-1">{{ $metric['label'] }}</div>
                                        @endif
                                        @if(!empty($metric['subtitle']))
                                            <div class="text-[11px] text-slate-500 mt-0.5">{{ $metric['subtitle'] }}</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- RIGHT 5 COLS: Book a Free Trial Card -->
                <div id="trial" class="{{ $hasOverviewContent ? 'lg:col-span-5' : 'lg:col-span-6 lg:col-start-4' }}">
                    <div class="glass-panel rounded-3xl p-6 sm:p-8 border-2 border-blue-200/90 shadow-xl shadow-blue-500/10 space-y-5 relative">
                        
                        <div class="flex items-center justify-between text-xs pb-3 border-b border-slate-100">
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 flex items-center gap-1.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                                {{ ($coaching?->demo_class_available ?? true) ? 'COMPLIMENTARY SESSION' : 'ADMISSION ENQUIRY' }}
                            </span>
                            @if($coaching?->demo_class_available ?? true)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-xs shadow-sm">
                                    ₹0 Initial Due
                                </span>
                            @elseif(!empty($coaching?->starting_fees))
                                <span class="px-2.5 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-700 font-bold text-xs shadow-sm">
                                    From ₹{{ number_format((float)$coaching->starting_fees) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-display text-2xl font-bold text-slate-900">
                                {{ ($coaching?->demo_class_available ?? true) ? 'Book a Free Trial' : 'Enquire Now' }}
                            </h3>
                            @if(!empty($coaching?->trial_description))
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $coaching->trial_description }}
                                </p>
                            @endif
                        </div>

                        @if(!is_null($coaching?->trial_capacity_percent) || !empty($coaching?->trial_slots_note))
                            <!-- Dynamic Capacity meter -->
                            @php
                                $capPercent = is_null($coaching?->trial_capacity_percent) ? null : max(0, min(100, (int)$coaching->trial_capacity_percent));
                            @endphp
                            <div class="space-y-2 bg-slate-50/90 p-4 rounded-2xl border border-slate-200/80 text-xs">
                                @if(!is_null($capPercent))
                                    <div class="flex justify-between items-center text-[11px]">
                                        <span class="text-slate-600 font-semibold">Capacity for this week:</span>
                                        <span class="text-blue-700 font-bold">{{ $capPercent }}% Reserved</span>
                                    </div>
                                    <div class="w-full h-2.5 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="bg-gradient-to-r from-blue-600 via-indigo-600 to-teal-500 h-full rounded-full" style="width: {{ $capPercent }}%;"></div>
                                    </div>
                                @endif
                                @if(!empty($coaching?->trial_slots_note))
                                    <div class="flex items-center justify-between text-[10px] text-slate-500">
                                        <span>⚡ {{ $coaching->trial_slots_note }}</span>
                                        <span class="text-emerald-600 font-bold">Instant Allocation</span>
                                    </div>
                                @endif
                            </div>
                        @endif

                        @php
                            if (!isset($commandoClasses)) {
                                $commandoClasses = \App\Models\CommandoClass::where('status', 1)
                                    ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                                    ->orderBy('order_no', 'asc')->get();
                            }
                            $disciplineOptions = $commandoClasses->isNotEmpty()
                                ? $commandoClasses->pluck('title')->filter()->values()
                                : collect(is_array($coaching?->courses_offered) ? $coaching->courses_offered : [])->filter()->values();
                        @endphp

                        <!-- Trial Booking Form (Submits to Commando Classes) -->
                        <form id="commando-trial-form" method="POST" action="{{ route('commando-classes.submit') }}" class="space-y-4 text-xs">
                            @csrf
                            <input type="hidden" name="coaching_id" value="{{ $coaching->id ?? 1 }}">
                            <input type="hidden" name="coaching_name" value="{{ $cName }}">
                            <input type="hidden" name="date" value="{{ date('Y-m-d') }}">

                            <div>
                                <label class="block text-slate-700 font-semibold mb-1.5">Full Name</label>
                                <input type="text" name="name" required placeholder="e.g., Aryan Sharma" class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition font-medium shadow-sm">
                            </div>

                            <div>
                                <label class="block text-slate-700 font-semibold mb-1.5">Mobile Contact</label>
                                <div class="flex rounded-xl overflow-hidden border border-slate-200 focus-within:border-blue-500 focus-within:ring-4 focus-within:ring-blue-50 transition shadow-sm bg-white">
                                    <span class="px-3.5 py-3 bg-slate-50 text-slate-600 border-r border-slate-200 font-bold">+91</span>
                                    <input type="tel" name="phone" required placeholder="98765 43210" pattern="[0-9]{10}" class="w-full px-3.5 py-3 bg-transparent text-slate-900 placeholder-slate-400 focus:outline-none font-medium">
                                </div>
                            </div>

                            @if($disciplineOptions->isNotEmpty())
                                <div>
                                    <label class="block text-slate-700 font-semibold mb-1.5">Primary Discipline</label>
                                    <select name="discipline" class="w-full px-4 py-3 rounded-xl bg-white border border-slate-200 text-slate-800 focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-50 transition font-medium shadow-sm">
                                        @foreach($disciplineOptions as $opt)
                                            <option value="{{ $opt }}">{{ $opt }}</option>
                                        @endforeach
                                        <option value="Combined Hybrid Pass">Combined Hybrid Pass</option>
                                    </select>
                                </div>
                            @endif

                            <div>
                                <label class="block text-slate-700 font-semibold mb-1.5">Preferred Slot Window</label>
                                <div class="grid grid-cols-2 gap-2.5">
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-white border border-blue-300 cursor-pointer hover:bg-blue-50/50 transition shadow-sm">
                                        <input type="radio" name="slot" value="dawn" checked class="text-blue-600 focus:ring-blue-500">
                                        <div>
                                            <div class="text-slate-900 font-bold text-xs">🌅 Dawn</div>
                                            <div class="text-[10px] text-slate-500">06:30 AM</div>
                                        </div>
                                    </label>
                                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer hover:bg-blue-50/50 transition shadow-sm">
                                        <input type="radio" name="slot" value="dusk" class="text-blue-600 focus:ring-blue-500">
                                        <div>
                                            <div class="text-slate-900 font-bold text-xs">🌙 Dusk</div>
                                            <div class="text-[10px] text-slate-500">07:00 PM</div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <button type="submit" id="trial-submit-btn" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold text-sm tracking-wide shadow-lg shadow-blue-600/30 hover:shadow-xl hover:shadow-blue-600/40 transition transform active:scale-[0.99] flex items-center justify-center gap-2 group mt-2">
                                <span id="trial-btn-text">Submit Trial Request</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>

                            <div id="trial-success" class="hidden p-3.5 bg-emerald-50 border border-emerald-300 rounded-xl text-emerald-800 text-center font-semibold text-xs shadow-sm">
                                ✓ Trial slot booked! Sensei desk will confirm via WhatsApp within 24 hours.
                            </div>

                            <div id="trial-error" class="hidden p-3.5 bg-rose-50 border border-rose-300 rounded-xl text-rose-800 text-center font-semibold text-xs shadow-sm"></div>

                            <!-- Trust bullets -->
                            <div class="pt-3.5 border-t border-slate-100 space-y-2 text-[11px] text-slate-500">
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-[10px]">✓</div>
                                    <span>100% Free • No credit card required</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-[10px]">✓</div>
                                    <span>Direct confirmation within 24 operational hours</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <div class="w-4 h-4 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-[10px]">✓</div>
                                    <span>Audited under FindStudyRoom Safety Protocols</span>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<!-- REST OF THE PAGE: CLEAN LIGHT THEME (NO BACKGROUND IMAGE) -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

    <!-- 3. CORE DISCIPLINES & LOCATION INFO (Dynamic Commando Classes Automatic Slider) -->
    @php
        if (!isset($commandoClasses)) {
            $commandoClasses = \App\Models\CommandoClass::where('status', 1)
                ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                ->orderBy('order_no', 'asc')->get();
        }
        $studioLocation = $commandoClasses->firstWhere('location_address', '!=', null) ?? $commandoClasses->first();

        // Duplicate classes if needed for seamless infinite automatic sliding across any screen width
        $sliderClasses = $commandoClasses;
        if ($commandoClasses->count() > 0 && $commandoClasses->count() < 6) {
            $sliderClasses = $commandoClasses->concat($commandoClasses);
            if ($sliderClasses->count() < 6) {
                $sliderClasses = $sliderClasses->concat($commandoClasses);
            }
        }
    @endphp
    @if($commandoClasses->isNotEmpty())
    <section id="disciplines" class="space-y-6">
        <!-- Header with Title (No Arrows) -->
        <div>
            <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 mb-1">CURRICULUM MODULES</div>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Core Disciplines</h2>
            <p class="text-xs text-slate-500 mt-1">Structured progressions from fundamentals to advanced application</p>
        </div>

        <!-- Core Disciplines Automatic Horizontal Slider Track -->
        <div id="disciplinesSliderWrapper" class="overflow-hidden py-3 px-1 -mx-1 select-none">
            <div id="disciplinesTrack" data-original-count="{{ $commandoClasses->count() }}" class="flex gap-5 cursor-grab will-change-transform">
                @foreach($sliderClasses as $cc)
                    @php
                        $theme = $cc->theme_config;
                    @endphp
                    <div class="discipline-card flex-shrink-0 w-[290px] sm:w-[330px] md:w-[360px] lg:w-[380px] glass-panel rounded-3xl p-6 flex flex-col justify-between group">
                        <div>
                            <div class="w-12 h-12 rounded-2xl {{ $theme['icon_bg'] }} border flex items-center justify-center mb-4 group-hover:scale-110 transition-transform shadow-sm">
                                {!! $cc->rendered_icon !!}
                            </div>
                            <h3 class="font-display text-lg font-bold text-slate-900 {{ $theme['hover_title'] }} transition">{{ $cc->title }}</h3>
                            @if($cc->tag)
                                <div class="text-[10px] font-extrabold {{ $theme['tag_text'] }} uppercase tracking-wider mt-0.5 mb-2.5">{{ $cc->tag }}</div>
                            @endif
                            @if($cc->description)
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    {{ $cc->description }}
                                </p>
                            @endif
                        </div>
                        @if($cc->duration || $cc->level)
                            <div class="pt-4 mt-5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500 font-mono">
                                @if($cc->duration)
                                    <span class="font-bold text-slate-800">⏱ {{ $cc->duration }}</span>
                                @else
                                    <span></span>
                                @endif
                                @if($cc->level)
                                    <span class="px-2.5 py-0.5 rounded-full {{ $theme['badge'] }} font-bold border">{{ $cc->level }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- 4. MEET THE MASTER INSTRUCTORS (Dynamic Automatic Slider) -->
    @php
        if (!isset($instructors)) {
            $instructors = \App\Models\CommandoInstructor::where('status', 1)
                ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                ->orderBy('order_no', 'asc')->get();
        }
        $sliderInstructors = $instructors;
        if ($instructors->count() > 1 && $instructors->count() < 6) {
            $sliderInstructors = $instructors->concat($instructors);
            if ($sliderInstructors->count() < 6) {
                $sliderInstructors = $sliderInstructors->concat($instructors);
            }
        }
    @endphp
    @if($instructors->isNotEmpty())
    <section id="instructors" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 mb-1">LINEAGE &amp; MASTERY</div>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Meet the Master Instructors</h2>
            </div>
            <p class="text-xs text-slate-500 max-w-md">
                Certified master instructors offering personalized guidance.
            </p>
        </div>

        <div id="instructorsSliderWrapper" class="overflow-hidden py-3 px-1 -mx-1 select-none">
            <div id="instructorsTrack" data-original-count="{{ $instructors->count() }}" class="flex gap-6 cursor-grab will-change-transform">
                @foreach($sliderInstructors as $inst)
                    @php
                        $theme = $inst->theme_config;
                    @endphp
                    <div class="instructor-card flex-shrink-0 w-[290px] sm:w-[330px] md:w-[360px] lg:w-[380px] glass-panel rounded-3xl overflow-hidden flex flex-col justify-between group">
                        <div>
                            <div class="h-64 sm:h-72 bg-gradient-to-tr {{ $theme['gradient'] }} border-b border-slate-100 relative p-4 flex items-center justify-center overflow-hidden">
                                <img src="{{ $inst->image_url }}" alt="{{ $inst->name }} - Instructor" title="{{ $inst->name }}" class="absolute inset-0 w-full h-full object-cover object-top group-hover:scale-105 transition duration-500" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=400&q=80';">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent pointer-events-none"></div>
                                @if($inst->rank_badge)
                                    <span class="absolute top-3 right-3 px-3 py-1 rounded-full {{ $theme['rank_badge'] }} font-mono text-[10px] font-extrabold uppercase shadow-md">
                                        {{ $inst->rank_badge }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-6 space-y-3">
                                <div>
                                    <h3 class="font-display text-lg font-bold text-slate-900">{{ $inst->name }}</h3>
                                    @if($inst->role_title)
                                        <div class="text-[10px] font-extrabold {{ $theme['role_text'] }} uppercase tracking-wider mt-0.5">{{ $inst->role_title }}</div>
                                    @endif
                                </div>
                                @if($inst->bio)
                                    <p class="text-xs text-slate-600 leading-relaxed">
                                        {{ $inst->bio }}
                                    </p>
                                @endif
                                @if(!empty($inst->specialties_list) || $inst->experience)
                                    <div class="flex flex-wrap gap-1.5 pt-2">
                                        @foreach($inst->specialties_list as $specialty)
                                            <span class="px-2.5 py-1 bg-slate-100 border border-slate-200 text-slate-700 text-[11px] rounded-lg font-medium">{{ $specialty }}</span>
                                        @endforeach
                                        @if($inst->experience)
                                            <span class="px-2.5 py-1 {{ $theme['exp_badge'] }} text-[11px] rounded-lg font-bold">{{ $inst->experience }}</span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-6">
                            <button onclick="document.getElementById('trial').scrollIntoView({behavior: 'smooth'})" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-900 hover:text-white border border-slate-200 text-slate-800 text-xs font-bold transition shadow-sm">
                                View Slots &amp; Bio &gt;
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

            <!-- 5. VERIFIED CLASS SCHEDULE / TIMETABLE (Dynamic) -->
            @php
                if (!isset($schedules)) {
                    $schedules = \App\Models\CommandoSchedule::where('status', 1)
                        ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                        ->orderBy('order_no', 'asc')->get();
                }
                $hasDawn   = $schedules->contains(fn($s) => !empty($s->dawn_title));
                $hasCadet  = $schedules->contains(fn($s) => !empty($s->cadet_title));
                $hasCombat = $schedules->contains(fn($s) => !empty($s->combat_title));
                $windowCount = ($hasDawn ? 1 : 0) + ($hasCadet ? 1 : 0) + ($hasCombat ? 1 : 0);
            @endphp
            @if($schedules->isNotEmpty() && $windowCount > 0)
            <section id="schedule" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 mb-1">WEEKLY MATRIX</div>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Verified Class Schedule</h2>
                    </div>

                    @if($windowCount > 1)
                        <!-- Window Filters -->
                        <div class="flex items-center gap-1.5 bg-white/90 backdrop-blur-md p-1 rounded-2xl border border-slate-200 text-xs shadow-sm">
                            <button onclick="filterSchedule('all', this)" class="schedule-tab px-3.5 py-1.5 rounded-xl bg-blue-600 text-white font-bold transition shadow-sm">All Windows</button>
                            @if($hasDawn)
                                <button onclick="filterSchedule('dawn', this)" class="schedule-tab px-3.5 py-1.5 rounded-xl text-slate-600 hover:text-slate-900 font-medium transition">Dawn Flow</button>
                            @endif
                            @if($hasCadet || $hasCombat)
                                <button onclick="filterSchedule('combat', this)" class="schedule-tab px-3.5 py-1.5 rounded-xl text-slate-600 hover:text-slate-900 font-medium transition">Dusk Combat</button>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Schedule Matrix Table -->
                <div class="glass-panel rounded-3xl overflow-hidden shadow-md">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/80 text-slate-700 uppercase tracking-wider text-[11px] font-bold">
                                    <th class="py-4 px-6 font-mono text-slate-500 w-32">DAY</th>
                                    @if($hasDawn)
                                        <th class="py-4 px-6 col-dawn">DAWN ROUTINE (06:30 - 08:30)</th>
                                    @endif
                                    @if($hasCadet)
                                        <th class="py-4 px-6 col-cadet">AFTERNOON CADETS (16:30 - 18:00)</th>
                                    @endif
                                    @if($hasCombat)
                                        <th class="py-4 px-6 col-combat">COMBAT PRIME (19:00 - 21:00)</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($schedules as $sched)
                                    <tr class="schedule-row transition">
                                        <td class="py-4 px-6 font-bold text-slate-900 font-mono bg-slate-50/40">{{ $sched->day }}</td>
                                        @if($hasDawn)
                                            <td class="py-4 px-6 col-dawn">
                                                @if($sched->dawn_title)
                                                    <div class="flex justify-between items-start gap-2">
                                                        <div>
                                                            <div class="font-bold text-slate-900">{{ $sched->dawn_title }}</div>
                                                            @if($sched->dawn_subtitle)
                                                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $sched->dawn_subtitle }}</div>
                                                            @endif
                                                        </div>
                                                        @if($sched->dawn_time)
                                                            <span class="font-mono text-blue-700 font-bold text-[11px] bg-blue-50 px-2.5 py-0.5 rounded-full border border-blue-200">{{ $sched->dawn_time }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                        @if($hasCadet)
                                            <td class="py-4 px-6 col-cadet">
                                                @if($sched->cadet_title)
                                                    <div class="flex justify-between items-start gap-2">
                                                        <div>
                                                            <div class="font-bold text-slate-900">{{ $sched->cadet_title }}</div>
                                                            @if($sched->cadet_subtitle)
                                                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $sched->cadet_subtitle }}</div>
                                                            @endif
                                                        </div>
                                                        @if($sched->cadet_time)
                                                            <span class="font-mono text-teal-700 font-bold text-[11px] bg-teal-50 px-2.5 py-0.5 rounded-full border border-teal-200">{{ $sched->cadet_time }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                        @if($hasCombat)
                                            <td class="py-4 px-6 col-combat">
                                                @if($sched->combat_title)
                                                    <div class="flex justify-between items-start gap-2">
                                                        <div>
                                                            <div class="font-bold text-slate-900">{{ $sched->combat_title }}</div>
                                                            @if($sched->combat_subtitle)
                                                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $sched->combat_subtitle }}</div>
                                                            @endif
                                                        </div>
                                                        @if($sched->combat_time)
                                                            <span class="font-mono text-rose-700 font-bold text-[11px] bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-200">{{ $sched->combat_time }}</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
            @endif

            <!-- 6. MEMBERSHIP TIERS (Dynamic) -->
            @php
                if (!isset($plans)) {
                    $plans = \App\Models\CommandoPlan::where('status', 1)
                        ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                        ->orderBy('order_no', 'asc')->get();
                }
            @endphp
            @if($plans->isNotEmpty())
            <section id="pricing" class="space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                    <div>
                        <div class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 mb-1">DIRECT INSTITUTIONAL RATES</div>
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-slate-900">Membership Tiers</h2>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-slate-600 font-medium">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span class="font-bold text-slate-800">Fixed Direct Rate Guarantee</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    @foreach($plans as $plan)
                        @php
                            $theme = $plan->theme_config;
                        @endphp
                        @if($plan->is_featured)
                            <!-- Featured Tier Card -->
                            <div class="glass-panel rounded-3xl p-7 sm:p-8 relative border-2 border-blue-600 bg-gradient-to-b from-blue-50/50 via-white to-white flex flex-col justify-between shadow-xl shadow-blue-500/10">
                                @if($plan->featured_badge)
                                    <div class="absolute -top-3.5 left-1/2 -translate-x-1/2 px-4 py-1 rounded-full bg-gradient-to-r from-blue-600 via-indigo-600 to-blue-700 text-white font-bold text-[10px] uppercase tracking-wider shadow-md">
                                        {{ $plan->featured_badge }}
                                    </div>
                                @endif

                                <div class="space-y-5 pt-2">
                                    <div>
                                        @if($plan->tag)
                                            <div class="text-[10px] font-extrabold {{ $theme['tag_color'] }} uppercase tracking-widest">{{ $plan->tag }}</div>
                                        @endif
                                        <h3 class="font-display text-2xl font-bold text-slate-900 mt-1">{{ $plan->title }}</h3>
                                        @if($plan->subtitle)
                                            <p class="text-xs text-slate-600 mt-1">{{ $plan->subtitle }}</p>
                                        @endif
                                    </div>

                                    @if($plan->price)
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-3xl font-black text-slate-900 font-display">{{ $plan->display_price }}</span>
                                            @if($plan->billing_period)
                                                <span class="text-xs text-slate-500 font-medium">{{ $plan->billing_period }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if(!empty($plan->features_list))
                                        <ul class="space-y-3 text-xs text-slate-800">
                                            @foreach($plan->features_list as $feat)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="w-4 h-4 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-[11px] flex-shrink-0">✓</span>
                                                    <span>{{ $feat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div class="pt-6 mt-6 border-t border-slate-100">
                                    <button onclick="document.getElementById('trial').scrollIntoView({behavior: 'smooth'})" class="w-full py-3.5 rounded-xl {{ $theme['button_class'] }} text-xs font-bold tracking-wider shadow-lg shadow-blue-600/30 transition">
                                        {{ $plan->button_text ?: 'Claim Elite Pass' }}
                                    </button>
                                </div>
                            </div>
                        @else
                            <!-- Standard Tier Card -->
                            <div class="glass-panel rounded-3xl p-7 sm:p-8 flex flex-col justify-between">
                                <div class="space-y-5">
                                    <div>
                                        @if($plan->tag)
                                            <div class="text-[10px] font-extrabold {{ $theme['tag_color'] }} uppercase tracking-widest">{{ $plan->tag }}</div>
                                        @endif
                                        <h3 class="font-display text-2xl font-bold text-slate-900 mt-1">{{ $plan->title }}</h3>
                                        @if($plan->subtitle)
                                            <p class="text-xs text-slate-500 mt-1">{{ $plan->subtitle }}</p>
                                        @endif
                                    </div>

                                    @if($plan->price)
                                        <div class="flex items-baseline gap-1">
                                            <span class="text-3xl font-black text-slate-900 font-display">{{ $plan->display_price }}</span>
                                            @if($plan->billing_period)
                                                <span class="text-xs text-slate-500 font-medium">{{ $plan->billing_period }}</span>
                                            @endif
                                        </div>
                                    @endif

                                    @if(!empty($plan->features_list))
                                        <ul class="space-y-3 text-xs text-slate-700">
                                            @foreach($plan->features_list as $feat)
                                                <li class="flex items-start gap-2.5">
                                                    <span class="{{ $theme['check_color'] }} font-bold">✓</span>
                                                    <span>{{ $feat }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>

                                <div class="pt-6 mt-6 border-t border-slate-100">
                                    <button onclick="document.getElementById('trial').scrollIntoView({behavior: 'smooth'})" class="w-full py-3 rounded-xl {{ $theme['button_class'] }} text-xs font-bold transition shadow-sm">
                                        {{ $plan->button_text ?: 'Select Plan' }}
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
            @endif

            <!-- 7. STUDIO MOMENTS (INSTAGRAM GALLERY GRID - Dynamic) -->
            @php
                if (!isset($galleries)) {
                    $galleries = \App\Models\CommandoGallery::where('status', 1)
                        ->when($coaching?->id, fn($q) => $q->where('coaching_id', $coaching->id))
                        ->orderBy('order_no', 'asc')->get();
                }
            @endphp
            @if($galleries->isNotEmpty())
            <section id="gallery" class="space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xl">📷</span>
                            <h2 class="font-display text-xl sm:text-2xl font-bold text-slate-900">Studio Moments</h2>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">Real atmosphere, verified sparring sessions, and community discipline.</p>
                    </div>
                    @if(isset($coaching) && !empty($coaching->instagram))
                        @php
                            $igRaw = trim($coaching->instagram);
                            $igPath = strtok($igRaw, '?');
                            $igHandle = ltrim(basename(rtrim($igPath, '/')), '@');
                            $igUrl = str_starts_with($igRaw, 'http') ? $igRaw : 'https://instagram.com/' . $igHandle;
                        @endphp
                        <a href="{{ $igUrl }}" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-slate-200 text-xs font-mono text-blue-600 hover:text-blue-800 shadow-sm transition">
                            <span class="font-bold">{{ '@' . $igHandle }}</span>
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($galleries as $gal)
                        <div class="relative group rounded-2xl overflow-hidden aspect-[4/3] bg-slate-100 border border-slate-200 shadow-sm">
                            <img src="{{ $gal->image_url }}" alt="{{ $gal->title }}" title="{{ $gal->title }} - Studio Gallery" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy" onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1555597673-b21d5c935865?auto=format&fit=crop&w=800&q=80';">
                            @if($gal->title)
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent opacity-0 group-hover:opacity-100 transition duration-300 flex items-end p-4">
                                    <span class="text-xs font-bold text-white">{{ $gal->title }}</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            @endif

            <!-- 8. TRUST & SAFETY PROTOCOLS BANNER (Dynamic Contact) -->
            <section class="rounded-3xl p-7 sm:p-9 text-white shadow-xl overflow-hidden bg-cover bg-center" style="background-image: linear-gradient(to right, rgba(37, 99, 235, 0.94), rgba(79, 70, 229, 0.94), rgba(13, 148, 136, 0.94)), url('https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1600&q=80');">
                <div class="flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="space-y-2 text-center md:text-left">
                        <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-[11px] font-bold uppercase tracking-wider">
                            🛡️ 100% Certified Facility
                        </div>
                        <h3 class="font-display text-2xl font-bold">Audited Under FindStudyRoom Standards</h3>
                        <p class="text-xs text-blue-100 max-w-xl">
                            Cleanliness inspected weekly, certified instructors with clean background verification, and transparent direct pricing without registration surcharges.
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <button onclick="document.getElementById('trial').scrollIntoView({behavior: 'smooth'})" class="px-5 py-3 rounded-xl bg-white text-blue-700 font-bold text-xs hover:bg-blue-50 transition shadow-md">
                            Book Complimentary Session
                        </button>
                        @php
                            $callPhone = $studioLocation?->phone ?: $cPhone;
                        @endphp
                        @if($callPhone)
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $callPhone) }}" class="px-5 py-3 rounded-xl bg-black/20 hover:bg-black/30 backdrop-blur-md text-white font-bold text-xs border border-white/20 transition">
                                Call Desk
                            </a>
                        @endif
                    </div>
                </div>
            </section>

    </div>
</div>

<!-- Interactive JS for Schedule Filter & Commando Classes Trial Booking -->
<script>
    function filterSchedule(windowType, btn) {
        document.querySelectorAll('.schedule-tab').forEach(b => {
            b.className = 'schedule-tab px-3.5 py-1.5 rounded-xl text-slate-600 hover:text-slate-900 font-medium transition';
        });
        btn.className = 'schedule-tab px-3.5 py-1.5 rounded-xl bg-blue-600 text-white font-bold transition shadow-sm';

        const dawnCols = document.querySelectorAll('.col-dawn');
        const cadetCols = document.querySelectorAll('.col-cadet');
        const combatCols = document.querySelectorAll('.col-combat');

        if (windowType === 'dawn') {
            dawnCols.forEach(el => el.classList.remove('hidden'));
            cadetCols.forEach(el => el.classList.add('hidden'));
            combatCols.forEach(el => el.classList.add('hidden'));
        } else if (windowType === 'combat') {
            dawnCols.forEach(el => el.classList.add('hidden'));
            cadetCols.forEach(el => el.classList.remove('hidden'));
            combatCols.forEach(el => el.classList.remove('hidden'));
        } else {
            dawnCols.forEach(el => el.classList.remove('hidden'));
            cadetCols.forEach(el => el.classList.remove('hidden'));
            combatCols.forEach(el => el.classList.remove('hidden'));
        }
    }

    // Dynamic AJAX submission for Commando Classes Free Trial
    document.addEventListener('DOMContentLoaded', function() {
        // Reusable Buttery-Smooth Automatic Slider (default 2-second interval, max 2000ms)
        function initAutoSlider(wrapperId, trackId, cardSelector, intervalMs = 2000) {
            const wrapper = document.getElementById(wrapperId);
            const track = document.getElementById(trackId);
            if (!wrapper || !track) return;

            const originalCount = parseInt(track.dataset.originalCount || '0', 10);
            if (originalCount <= 1) {
                track.classList.remove('cursor-grab');
                return;
            }

            let currentIndex = 0;
            let autoTimer = null;
            let isUserInteracting = false;
            let isResetting = false;

            function getStep() {
                const card = track.querySelector(cardSelector);
                if (!card) return 380;
                const style = window.getComputedStyle(track);
                const gap = parseFloat(style.columnGap || style.gap || '20');
                return card.offsetWidth + gap;
            }

            function setPosition(animate = true) {
                if (animate) {
                    track.style.transition = 'transform 650ms cubic-bezier(0.25, 1, 0.5, 1)';
                } else {
                    track.style.transition = 'none';
                }
                const step = getStep();
                track.style.transform = `translateX(-${currentIndex * step}px)`;
            }

            function slideNext() {
                if (isUserInteracting || isResetting) return;

                currentIndex++;
                setPosition(true);

                // If reached or passed the cloned duplicate point
                if (currentIndex >= originalCount) {
                    isResetting = true;
                    // After the 650ms smooth transition ends, instantly reset to 0
                    setTimeout(() => {
                        currentIndex = 0;
                        setPosition(false);
                        isResetting = false;
                    }, 680);
                }
            }

            function startTimer() {
                stopTimer();
                autoTimer = setInterval(slideNext, intervalMs);
            }

            function stopTimer() {
                if (autoTimer) {
                    clearInterval(autoTimer);
                    autoTimer = null;
                }
            }

            // Pause on hover
            wrapper.addEventListener('mouseenter', function () {
                isUserInteracting = true;
                stopTimer();
            });

            wrapper.addEventListener('mouseleave', function () {
                isUserInteracting = false;
                startTimer();
            });

            // Pause on touch
            wrapper.addEventListener('touchstart', function () {
                isUserInteracting = true;
                stopTimer();
            }, { passive: true });

            wrapper.addEventListener('touchend', function () {
                isUserInteracting = false;
                startTimer();
            }, { passive: true });

            // Window resize handler to maintain exact pixel positioning
            window.addEventListener('resize', function () {
                setPosition(false);
            });

            // Touch Swipe & Mouse Drag
            let isDown = false;
            let startX = 0;
            let dragDistance = 0;

            function handleDragStart(x) {
                if (isResetting) return;
                isDown = true;
                isUserInteracting = true;
                stopTimer();
                startX = x;
                dragDistance = 0;
                track.style.transition = 'none';
                track.classList.add('cursor-grabbing');
                track.classList.remove('cursor-grab');
            }

            function handleDragMove(x) {
                if (!isDown) return;
                dragDistance = x - startX;
                const step = getStep();
                track.style.transform = `translateX(-${currentIndex * step - dragDistance}px)`;
            }

            function handleDragEnd() {
                if (!isDown) return;
                isDown = false;
                track.classList.remove('cursor-grabbing');
                track.classList.add('cursor-grab');

                const threshold = 60;
                if (dragDistance < -threshold) {
                    slideNext();
                } else if (dragDistance > threshold) {
                    currentIndex = currentIndex > 0 ? currentIndex - 1 : originalCount - 1;
                    setPosition(true);
                } else {
                    setPosition(true);
                }

                setTimeout(() => {
                    isUserInteracting = false;
                    startTimer();
                }, 1000);
            }

            track.addEventListener('mousedown', (e) => handleDragStart(e.pageX));
            window.addEventListener('mousemove', (e) => { if (isDown) handleDragMove(e.pageX); });
            window.addEventListener('mouseup', () => { if (isDown) handleDragEnd(); });

            track.addEventListener('touchstart', (e) => handleDragStart(e.touches[0].pageX), { passive: true });
            track.addEventListener('touchmove', (e) => handleDragMove(e.touches[0].pageX), { passive: true });
            track.addEventListener('touchend', handleDragEnd);

            // Start automatic sliding
            startTimer();
        }

        initAutoSlider('disciplinesSliderWrapper', 'disciplinesTrack', '.discipline-card', 2000);
        initAutoSlider('instructorsSliderWrapper', 'instructorsTrack', '.instructor-card', 2000);

        const trialForm = document.getElementById('commando-trial-form');
        const successBox = document.getElementById('trial-success');
        const errorBox = document.getElementById('trial-error');
        const submitBtn = document.getElementById('trial-submit-btn');
        const btnText = document.getElementById('trial-btn-text');

        if (trialForm) {
            trialForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (successBox) successBox.classList.add('hidden');
                if (errorBox) errorBox.classList.add('hidden');
                
                if (submitBtn) submitBtn.disabled = true;
                const originalText = btnText ? btnText.textContent : 'Submit Trial Request';
                if (btnText) btnText.textContent = 'Reserving your trial session...';

                const formData = new FormData(trialForm);

                fetch("{{ route('commando-classes.submit') }}", {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: formData
                })
                .then(async response => {
                    const data = await response.json().catch(() => ({}));
                    if (!response.ok) {
                        throw data;
                    }
                    return data;
                })
                .then(data => {
                    if (successBox) {
                        successBox.classList.remove('hidden');
                        successBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }
                    trialForm.reset();
                    if (btnText) btnText.textContent = 'Trial Slot Reserved!';
                    setTimeout(() => {
                        if (submitBtn) submitBtn.disabled = false;
                        if (btnText) btnText.textContent = originalText;
                    }, 4000);
                })
                .catch(err => {
                    if (submitBtn) submitBtn.disabled = false;
                    if (btnText) btnText.textContent = originalText;
                    let errorMsg = 'Could not reserve session. Please verify your contact details and try again.';
                    if (err && err.errors) {
                        const firstKey = Object.keys(err.errors)[0];
                        errorMsg = err.errors[firstKey][0];
                    } else if (err && err.message) {
                        errorMsg = err.message;
                    }
                    if (errorBox) {
                        errorBox.textContent = '⚠ ' + errorMsg;
                        errorBox.classList.remove('hidden');
                        errorBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    } else {
                        alert(errorMsg);
                    }
                });
            });
        }
    });
</script>
@endsection
