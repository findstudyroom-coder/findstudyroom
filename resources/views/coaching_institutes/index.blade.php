@extends('master')

@php
    $seo = [
        'title' => $cityClean
            ? "Best Coaching Institutes in {$cityClean} | FindStudyRoom"
            : 'Best Competitive Coaching Institutes in India | FindStudyRoom',
        'description' => $cityClean
            ? "Compare top coaching institutes in {$cityClean} for UPSC, SSC, Banking, NEET, and JEE. View course fees, faculty mentors, student reviews, and book counselling."
            : 'Browse verified competitive exam coaching institutes across India for UPSC, RPSC, SSC, Banking, NEET, and JEE. Compare course fees, results, and book free counselling.',
        'canonical' => $canonical,
        'meta_robots' => 'index, follow',
    ];
@endphp

@section('content')
<div class="bg-slate-50 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wide border border-blue-200">
                    Verified Academic Institutes
                </span>
                <h1 class="font-display text-3xl sm:text-4xl font-bold text-slate-900 mt-2">
                    {{ $cityClean ? "Best Coaching Institutes in {$cityClean}" : 'Competitive Exam Coaching Institutes' }}
                </h1>
                <p class="text-slate-600 text-sm sm:text-base mt-1.5 max-w-2xl">
                    Compare courses, transparent fee structures, experienced faculty mentors, campus facilities, and verified student reviews.
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('coaching-institute.index') }}" class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-6">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search institute name, exam, city, or locality..." class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
            </div>
            <div class="md:col-span-4">
                <select name="city" class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 focus:border-blue-600 focus:ring-2 focus:ring-blue-600/20">
                    <option value="">All Cities</option>
                    @foreach($cities as $cityOpt)
                        <option value="{{ $cityOpt }}" {{ request('city') === $cityOpt ? 'selected' : '' }}>{{ $cityOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-2 flex gap-2">
                <button type="submit" class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm py-2.5 px-4 transition">Search</button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($institutes as $inst)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="relative h-44 bg-slate-100">
                            <img src="{{ $inst->cover_image_url }}" alt="{{ $inst->name }}" class="w-full h-full object-cover">
                            @if($inst->is_verified)
                                <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-200">
                                    ✓ Verified
                                </span>
                            @endif
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 text-xs font-bold border border-amber-200">
                                ★ {{ number_format($inst->rating, 1) }} ({{ $inst->review_count }})
                            </span>
                        </div>
                        <div class="p-5 space-y-3">
                            <div class="flex items-start gap-3">
                                <img src="{{ $inst->logo_url }}" alt="{{ $inst->name }} logo" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shrink-0">
                                <div class="min-w-0">
                                    <h2 class="font-bold text-lg text-slate-900 leading-snug">{{ $inst->name }}</h2>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ collect([$inst->address, $inst->city, $inst->state])->filter()->implode(', ') }}</p>
                                </div>
                            </div>
                            <p class="text-sm text-slate-600 line-clamp-2">{{ $inst->tagline }}</p>
                            @if(!empty($inst->exam_tags))
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(array_slice($inst->exam_tags, 0, 4) as $tag)
                                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">{{ $tag }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="px-5 pb-5 pt-2 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-medium">{{ count($inst->courses ?? []) }} Courses Listed</span>
                        <a href="{{ $inst->public_url }}" class="inline-flex items-center gap-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 transition">
                            View Institute →
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-slate-500">
                    No coaching institutes matched your search criteria.
                </div>
            @endforelse
        </div>

        <div>
            {{ $institutes->links() }}
        </div>
    </div>
</div>
@endsection

